<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Kreait\Laravel\Firebase\Facades\Firebase;

class MateriController extends Controller
{
    protected $database;
    protected $storage;

    public function __construct()
        {
            $serviceAccountPath = base_path(env('FIREBASE_CREDENTIALS'));

            if (!file_exists($serviceAccountPath)) {
                abort(500, 'File kredensial tidak ditemukan');
            }

            putenv('GOOGLE_APPLICATION_CREDENTIALS=' . $serviceAccountPath);
            // Tambahkan ini supaya sinkron dengan .env
            putenv('GOOGLE_CLOUD_PROJECT=' . env('FIREBASE_PROJECT_ID'));

            $this->database = Firebase::firestore()->database();
            $this->storage = Firebase::storage();
        }

    /**
     * Tampilkan semua daftar materi dan kuis
     */
    public function index()
    {
        $materiRef = $this->database->collection('materi');
        $materiDocs = $materiRef->documents();

        $kuisRef = $this->database->collection('kuis');
        $kuisDocs = $kuisRef->documents();
        
        return view('admin.materi.index', compact('materiDocs', 'kuisDocs'));
    }

    /**
     * Form tambah materi dasar (Lontara)
     */
    public function create()
    {
        return view('admin.materi.create');
    }

    /**
     * Simpan materi ke Firebase
     */
    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required',
            'aksara' => 'required',
            'audio' => 'required|mimes:mp3,wav|max:2048',
            'animasi_key' => 'required',
        ]);

        try {
            //Upload Audio Materi
            $file = $request->file('audio');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $bucket = $this->storage->getBucket();
            
            $bucket->upload(
                fopen($file->getRealPath(), 'r'),
                ['name' => 'audio/' . $fileName]
            );

            $audioUrl = "https://storage.googleapis.com/" . $bucket->name() . "/audio/" . $fileName;

            //$audioUrl = "pending_credit_card_activation";

             //Simpan ke Firestore Koleksi 'materi'
            $this->database->collection('materi')->add([
                'judul' => $request->judul,
                'aksara' => $request->aksara,
                'audio_url' => $audioUrl,
                'animasi_key' => $request->animasi_key,
                'created_at' => now(),
            ]);

            return redirect()->route('materi.index')->with('success', 'Materi Lontara berhasil disimpan!');

        } catch (\Exception $e) {
            return back()->with('error', 'Gagal: ' . $e->getMessage());
        }
    }

    /**
     * Form tambah kuis (Multi-level)
     */
    public function createKuis()
    {
        return view('admin.materi.create_kuis');
    }

    /**
     * Simpan kuis ke Firebase dengan tingkat kesulitan
     */
    public function storeKuis(Request $request)
    {
        $request->validate([
            'level' => 'required', // mudah, sedang, susah
            'tipe_soal' => 'required', // teks, gambar, suara
            'pertanyaan' => 'required',
            'opsi_a' => 'required',
            'opsi_b' => 'required',
            'opsi_c' => 'required',
            'opsi_d' => 'required',
            'jawaban_benar' => 'required',
        ]);

        try {
            $dataSoal = [
                'level' => $request->level,
                'tipe_soal' => $request->tipe_soal,
                'pertanyaan' => $request->pertanyaan,
                'opsi' => [
                    'a' => $request->opsi_a,
                    'b' => $request->opsi_b,
                    'c' => $request->opsi_c,
                    'd' => $request->opsi_d,
                ],
                'jawaban_benar' => $request->jawaban_benar,
                'created_at' => now(),
            ];

            // Jika ada media tambahan (Gambar/Suara untuk soal)
            if ($request->hasFile('media_soal')) {
                $file = $request->file('media_soal');
                $fileName = time() . '_' . $file->getClientOriginalName();
                $bucket = $this->storage->getBucket();
                
                $bucket->upload(
                    fopen($file->getRealPath(), 'r'),
                    ['name' => 'kuis/' . $fileName]
                );

                $dataSoal['media_url'] = "https://storage.googleapis.com/" . $bucket->name() . "/kuis/" . $fileName;
            }

            // Simpan ke Firestore Koleksi 'kuis'
            $this->database->collection('kuis')->add($dataSoal);

            return redirect()->route('materi.index')->with('success', 'Soal Kuis berhasil ditambahkan!');

        } catch (\Exception $e) {
            return back()->with('error', 'Gagal simpan kuis: ' . $e->getMessage());
        }
    }
}