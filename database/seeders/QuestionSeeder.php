<?php

namespace Database\Seeders;

use App\Models\Question;
use Illuminate\Database\Seeder;

class QuestionSeeder extends Seeder
{
    private function shuffleOptions($options)
    {
        shuffle($options);
        return $options;
    }

    public function run(): void
    {
        // Hapus pertanyaan lama terlebih dahulu
        Question::where('category', 'personality')->delete();

        $questions = [
            [
                'question_text' => 'Ketika menghadapi hambatan, respons pertama Anda adalah...',
                'category' => 'personality',
                'options' => json_encode($this->shuffleOptions([
                    ['text' => 'Langsung mencari cara untuk mengatasinya', 'value' => 10],
                    ['text' => 'Berhenti sebentar untuk berpikir', 'value' => 7],
                    ['text' => 'Meminta bantuan orang lain', 'value' => 5],
                    ['text' => 'Menyerah dan mencari alternatif lain', 'value' => 2],
                ])),
            ],
            [
                'question_text' => 'Dalam lingkungan kerja yang ramai, Anda lebih suka...',
                'category' => 'personality',
                'options' => json_encode($this->shuffleOptions([
                    ['text' => 'Menjadi bagian dari percakapan utama', 'value' => 10],
                    ['text' => 'Berbincang dengan beberapa rekan dekat', 'value' => 7],
                    ['text' => 'Mendengarkan dan mengamati dari samping', 'value' => 5],
                    ['text' => 'Mengerjakan tugas sendiri di tempat yang tenang', 'value' => 2],
                ])),
            ],
            [
                'question_text' => 'Saat memilih strategi kerja, Anda cenderung...',
                'category' => 'personality',
                'options' => json_encode($this->shuffleOptions([
                    ['text' => 'Langsung eksekusi berdasarkan insting', 'value' => 10],
                    ['text' => 'Membuat rencana yang matang sebelum bertindak', 'value' => 7],
                    ['text' => 'Berdiskusi lama dengan tim', 'value' => 5],
                    ['text' => 'Mengikuti apa yang biasanya dilakukan', 'value' => 2],
                ])),
            ],
            [
                'question_text' => 'Dalam mengatur pekerjaan, Anda adalah tipe...',
                'category' => 'personality',
                'options' => json_encode($this->shuffleOptions([
                    ['text' => 'Deadline-driven, kerja habis menit terakhir', 'value' => 10],
                    ['text' => 'Terstruktur dan metodis dari awal', 'value' => 7],
                    ['text' => 'Mengikuti alur sesuai kondisi harian', 'value' => 5],
                    ['text' => 'Sering tergesa-gesa dan tidak teratur', 'value' => 2],
                ])),
            ],
            [
                'question_text' => 'Ketika ada perbedaan pendapat dalam tim, Anda...',
                'category' => 'personality',
                'options' => json_encode($this->shuffleOptions([
                    ['text' => 'Percaya diri membela pendapat Anda dengan argumen kuat', 'value' => 10],
                    ['text' => 'Menyampaikan pendapat dengan sopan dan tertarik mendengar', 'value' => 7],
                    ['text' => 'Mengalah demi harmoni tim', 'value' => 5],
                    ['text' => 'Diam dan menghindari konfrontasi', 'value' => 2],
                ])),
            ],
            [
                'question_text' => 'Ketika menghadapi masalah mendadak, Anda biasanya...',
                'category' => 'personality',
                'options' => json_encode($this->shuffleOptions([
                    ['text' => 'Langsung bertindak untuk menyelesaikannya', 'value' => 10],
                    ['text' => 'Berpikir dulu sebelum bertindak', 'value' => 7],
                    ['text' => 'Mencari bantuan dari orang lain', 'value' => 5],
                    ['text' => 'Membiarkan masalah tersebut berlalu', 'value' => 2],
                ])),
            ],
            [
                'question_text' => 'Dalam situasi sosial yang baru, Anda lebih cenderung...',
                'category' => 'personality',
                'options' => json_encode($this->shuffleOptions([
                    ['text' => 'Menjadi pusat perhatian dan inisiatif berbicara', 'value' => 10],
                    ['text' => 'Berbicara dengan beberapa orang dekat', 'value' => 7],
                    ['text' => 'Mengamati dulu sebelum bergabung', 'value' => 5],
                    ['text' => 'Menyendiri di sudut', 'value' => 2],
                ])),
            ],
            [
                'question_text' => 'Saat harus membuat pilihan penting, Anda...',
                'category' => 'personality',
                'options' => json_encode($this->shuffleOptions([
                    ['text' => 'Cepat dan tegas mengambil keputusan', 'value' => 10],
                    ['text' => 'Mempertimbangkan berbagai opsi dengan cermat', 'value' => 7],
                    ['text' => 'Membutuhkan waktu lama untuk berpikir', 'value' => 5],
                    ['text' => 'Sulit mengambil keputusan sendiri', 'value' => 2],
                ])),
            ],
            [
                'question_text' => 'Cara Anda menyelesaikan tugas penting...',
                'category' => 'personality',
                'options' => json_encode($this->shuffleOptions([
                    ['text' => 'Selesai dengan cepat dan efisien', 'value' => 10],
                    ['text' => 'Teratur dan sistematis sesuai rencana', 'value' => 7],
                    ['text' => 'Fleksibel dan adaptif sesuai kondisi', 'value' => 5],
                    ['text' => 'Menunda sampai deadline sudah dekat', 'value' => 2],
                ])),
            ],
            [
                'question_text' => 'Saat dipilih sebagai pemimpin proyek, Anda...',
                'category' => 'personality',
                'options' => json_encode($this->shuffleOptions([
                    ['text' => 'Mengambil alih kepemimpinan dengan percaya diri', 'value' => 10],
                    ['text' => 'Menjadi anggota aktif yang berkontribusi besar', 'value' => 7],
                    ['text' => 'Mengikuti arah mayoritas tim', 'value' => 5],
                    ['text' => 'Lebih suka bekerja sebagai anggota biasa', 'value' => 2],
                ])),
            ],
            [
                'question_text' => 'Ketika menerima kritik dari atasan, Anda...',
                'category' => 'personality',
                'options' => json_encode($this->shuffleOptions([
                    ['text' => 'Menerimanya dengan terbuka dan langsung memperbaiki', 'value' => 10],
                    ['text' => 'Mendengarkan tapi tetap mempertahankan pandangan', 'value' => 7],
                    ['text' => 'Merasa defensif dan tersinggung', 'value' => 5],
                    ['text' => 'Mengabaikannya dan melanjutkan cara kerja', 'value' => 2],
                ])),
            ],
            [
                'question_text' => 'Saat dihadapkan pada teknologi atau metode baru, Anda...',
                'category' => 'personality',
                'options' => json_encode($this->shuffleOptions([
                    ['text' => 'Antusias langsung mencoba dan menguasainya', 'value' => 10],
                    ['text' => 'Tertarik dan belajar dengan terstruktur', 'value' => 7],
                    ['text' => 'Hati-hati dan banyak bertanya sebelum coba', 'value' => 5],
                    ['text' => 'Ragu dan menunggu orang lain mencoba dulu', 'value' => 2],
                ])),
            ],
            [
                'question_text' => 'Dalam mengelola waktu dan prioritas, Anda adalah tipe...',
                'category' => 'personality',
                'options' => json_encode($this->shuffleOptions([
                    ['text' => 'Sangat terorganisir dengan perencanaan detail', 'value' => 10],
                    ['text' => 'Cukup terorganisir namun tetap fleksibel', 'value' => 7],
                    ['text' => 'Spontan dan mengikuti alur kejadian', 'value' => 5],
                    ['text' => 'Sangat bebas tanpa struktur tertentu', 'value' => 2],
                ])),
            ],
            [
                'question_text' => 'Menghadapi deadline yang ketat membuat Anda...',
                'category' => 'personality',
                'options' => json_encode($this->shuffleOptions([
                    ['text' => 'Langsung fokus mencari solusi terbaik', 'value' => 10],
                    ['text' => 'Berbagi beban dengan teman atau mentor', 'value' => 7],
                    ['text' => 'Butuh waktu sendiri untuk memproses tekanan', 'value' => 5],
                    ['text' => 'Merasa takut dan cemas menghadapinya', 'value' => 2],
                ])),
            ],
            [
                'question_text' => 'Dalam kehidupan sosial Anda, Anda adalah tipe...',
                'category' => 'personality',
                'options' => json_encode($this->shuffleOptions([
                    ['text' => 'Penghubung yang mudah kenal banyak orang baru', 'value' => 10],
                    ['text' => 'Memiliki lingkaran pertemanan yang stabil', 'value' => 7],
                    ['text' => 'Punya beberapa teman dekat pilihan', 'value' => 5],
                    ['text' => 'Lebih suka menyendiri atau hanya satu dua teman', 'value' => 2],
                ])),
            ],
        ];

        // Shuffle urutan pertanyaan
        shuffle($questions);

        foreach ($questions as $question) {
            Question::create($question);
        }
    }
}
