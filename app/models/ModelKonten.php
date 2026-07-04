<?php
// app/models/ModelKonten.php
// ModelMateri, ModelTugas, ModelKuis, ModelForum, ModelPengumuman, ModelKalender, ModelPemberitahuan

require_once __DIR__ . '/../../core/BasisData.php';

class ModelMateri
{
    public static function ambilBerdasarkanMataKuliah(int $idMataKuliah): array
    {
        return BasisData::ambilSemua(
            'SELECT m.*,u.name AS nama_pengunggah FROM materials m
             JOIN users u ON m.uploaded_by=u.id
             WHERE m.course_id=? ORDER BY m.order_num,m.created_at', [$idMataKuliah]
        );
    }

    public static function ambilBerdasarkanId(int $id): ?array
    {
        return BasisData::ambilSatu('SELECT * FROM materials WHERE id=?', [$id]);
    }

    public static function buat(array $data): int
    {
        return BasisData::jalankan(
            'INSERT INTO materials (course_id,title,description,type,filename,file_size,uploaded_by) VALUES (?,?,?,?,?,?,?)',
            [$data['course_id'], trim($data['title']), trim($data['description']??''),
             $data['type'], $data['filename'], $data['file_size'], $data['uploaded_by']]
        );
    }

    public static function hapus(int $id): void { BasisData::jalankan('DELETE FROM materials WHERE id=?', [$id]); }

    public static function hitung(): int
    {
        $b = BasisData::ambilSatu('SELECT COUNT(*) AS jml FROM materials');
        return (int)($b['jml'] ?? 0);
    }
}

class ModelTugas
{
    public static function ambilBerdasarkanMataKuliah(int $idMataKuliah): array
    {
        return BasisData::ambilSemua(
            'SELECT a.*,
             (SELECT COUNT(*) FROM submissions WHERE assignment_id=a.id) AS jumlah_dikumpulkan,
             (SELECT COUNT(*) FROM submissions WHERE assignment_id=a.id AND score IS NOT NULL) AS jumlah_dinilai
             FROM assignments a WHERE a.course_id=? ORDER BY a.deadline', [$idMataKuliah]
        );
    }

    public static function ambilBerdasarkanId(int $id): ?array
    {
        return BasisData::ambilSatu('SELECT * FROM assignments WHERE id=?', [$id]);
    }

    public static function ambilSemuaPengumpulan(int $idTugas): array
    {
        return BasisData::ambilSemua(
            'SELECT s.*,u.name,u.identifier FROM submissions s JOIN users u ON s.user_id=u.id
             WHERE s.assignment_id=? ORDER BY s.submitted_at', [$idTugas]
        );
    }

    public static function ambilPengumpulanPengguna(int $idTugas, int $idPengguna): ?array
    {
        return BasisData::ambilSatu(
            'SELECT * FROM submissions WHERE assignment_id=? AND user_id=?', [$idTugas, $idPengguna]
        );
    }

    public static function ambilPengumpulanBerdasarkanId(int $id): ?array
    {
        return BasisData::ambilSatu('SELECT * FROM submissions WHERE id=?', [$id]);
    }

    public static function simpanPengumpulan(array $data): void
    {
        BasisData::jalankan(
            'INSERT INTO submissions (assignment_id,user_id,filename,notes) VALUES (?,?,?,?)
             ON DUPLICATE KEY UPDATE filename=VALUES(filename),notes=VALUES(notes),submitted_at=NOW()',
            [$data['assignment_id'], $data['user_id'], $data['filename'], $data['notes']??null]
        );
    }

    public static function beriNilai(int $idPengumpulan, int $nilai, string $umpanBalik): void
    {
        BasisData::jalankan(
            'UPDATE submissions SET score=?,feedback=?,graded_at=NOW() WHERE id=?',
            [$nilai, $umpanBalik, $idPengumpulan]
        );
    }

    public static function buat(array $data): int
    {
        return BasisData::jalankan(
            'INSERT INTO assignments (course_id,title,description,deadline,max_score,created_by) VALUES (?,?,?,?,?,?)',
            [$data['course_id'], trim($data['title']), trim($data['description']),
             $data['deadline'], (int)($data['max_score']??100), $data['created_by']]
        );
    }

    public static function hapus(int $id): void { BasisData::jalankan('DELETE FROM assignments WHERE id=?', [$id]); }
}

class ModelKuis
{
    public static function ambilBerdasarkanMataKuliah(int $idMataKuliah): array
    {
        return BasisData::ambilSemua(
            'SELECT q.*,
             (SELECT COUNT(*) FROM quiz_questions WHERE quiz_id=q.id) AS jumlah_soal,
             (SELECT COUNT(DISTINCT user_id) FROM quiz_attempts WHERE quiz_id=q.id AND finished_at IS NOT NULL) AS jumlah_peserta
             FROM quizzes q WHERE q.course_id=? ORDER BY q.created_at', [$idMataKuliah]
        );
    }

    public static function ambilBerdasarkanId(int $id): ?array
    {
        return BasisData::ambilSatu('SELECT * FROM quizzes WHERE id=?', [$id]);
    }

    public static function ambilSoal(int $idKuis): array
    {
        return BasisData::ambilSemua('SELECT * FROM quiz_questions WHERE quiz_id=? ORDER BY order_num', [$idKuis]);
    }

    public static function ambilPercobaanPengguna(int $idKuis, int $idPengguna): array
    {
        return BasisData::ambilSemua(
            'SELECT * FROM quiz_attempts WHERE quiz_id=? AND user_id=? ORDER BY started_at',
            [$idKuis, $idPengguna]
        );
    }

    public static function ambilSemuaPercobaan(int $idKuis): array
    {
        return BasisData::ambilSemua(
            'SELECT qa.*,u.name,u.identifier FROM quiz_attempts qa JOIN users u ON qa.user_id=u.id
             WHERE qa.quiz_id=? AND qa.finished_at IS NOT NULL ORDER BY qa.score DESC', [$idKuis]
        );
    }

    public static function mulaiPercobaan(int $idKuis, int $idPengguna): int
    {
        return BasisData::jalankan(
            'INSERT INTO quiz_attempts (quiz_id,user_id) VALUES (?,?)', [$idKuis, $idPengguna]
        );
    }

    public static function selesaikanPercobaan(int $id, float $nilai, int $jmlBenar, int $totalSoal, int $durasiDetik): void
    {
        BasisData::jalankan(
            'UPDATE quiz_attempts SET score=?,total_correct=?,total_questions=?,time_taken=?,finished_at=NOW() WHERE id=?',
            [$nilai, $jmlBenar, $totalSoal, $durasiDetik, $id]
        );
    }

    public static function simpanJawaban(int $idPercobaan, int $idSoal, string $jawaban, bool $benar): void
    {
        BasisData::jalankan(
            'INSERT INTO quiz_attempt_answers (attempt_id,question_id,given_ans,is_correct) VALUES (?,?,?,?)',
            [$idPercobaan, $idSoal, $jawaban, (int)$benar]
        );
    }

    public static function buat(array $data): int
    {
        return BasisData::jalankan(
            'INSERT INTO quizzes (course_id,title,description,duration,deadline,max_attempts,pass_score,created_by) VALUES (?,?,?,?,?,?,?,?)',
            [$data['course_id'], trim($data['title']), trim($data['description']??''),
             (int)($data['duration']??30), $data['deadline']?:null,
             (int)($data['max_attempts']??1), (int)($data['pass_score']??60), $data['created_by']]
        );
    }

    public static function tambahSoal(array $data): void
    {
        BasisData::jalankan(
            'INSERT INTO quiz_questions (quiz_id,question,opt_a,opt_b,opt_c,opt_d,correct_ans,order_num) VALUES (?,?,?,?,?,?,?,?)',
            [$data['quiz_id'], trim($data['question']), trim($data['opt_a']),
             trim($data['opt_b']), trim($data['opt_c']), trim($data['opt_d']),
             $data['correct_ans'], $data['order_num']??0]
        );
    }

    public static function hapus(int $id): void { BasisData::jalankan('DELETE FROM quizzes WHERE id=?', [$id]); }

    public static function hitung(): int
    {
        $b = BasisData::ambilSatu('SELECT COUNT(*) AS jml FROM quizzes');
        return (int)($b['jml'] ?? 0);
    }
}

class ModelForum
{
    public static function ambilUtasBerdasarkanMataKuliah(int $idMataKuliah): array
    {
        return BasisData::ambilSemua(
            'SELECT ft.*,u.name AS nama_penulis,u.avatar,u.role AS peran_penulis,
             (SELECT COUNT(*) FROM forum_replies WHERE thread_id=ft.id) AS jumlah_balasan
             FROM forum_threads ft JOIN users u ON ft.user_id=u.id
             WHERE ft.course_id=? ORDER BY ft.is_pinned DESC,ft.updated_at DESC', [$idMataKuliah]
        );
    }

    public static function ambilUtasBerdasarkanId(int $id): ?array
    {
        return BasisData::ambilSatu(
            'SELECT ft.*,u.name AS nama_penulis,u.avatar,u.role AS peran_penulis
             FROM forum_threads ft JOIN users u ON ft.user_id=u.id WHERE ft.id=?', [$id]
        );
    }

    public static function ambilBalasan(int $idUtas): array
    {
        return BasisData::ambilSemua(
            'SELECT fr.*,u.name AS nama_penulis,u.avatar,u.role AS peran_penulis
             FROM forum_replies fr JOIN users u ON fr.user_id=u.id
             WHERE fr.thread_id=? ORDER BY fr.created_at', [$idUtas]
        );
    }

    public static function buatUtas(array $data): int
    {
        return BasisData::jalankan(
            'INSERT INTO forum_threads (course_id,user_id,title,content) VALUES (?,?,?,?)',
            [$data['course_id'], $data['user_id'], trim($data['title']), trim($data['content'])]
        );
    }

    public static function tambahBalasan(array $data): void
    {
        BasisData::jalankan(
            'INSERT INTO forum_replies (thread_id,user_id,content) VALUES (?,?,?)',
            [$data['thread_id'], $data['user_id'], trim($data['content'])]
        );
        BasisData::jalankan('UPDATE forum_threads SET updated_at=NOW() WHERE id=?', [$data['thread_id']]);
    }

    public static function tandaiTerbaik(int $idBalasan, int $idUtas): void
    {
        BasisData::jalankan('UPDATE forum_replies SET is_best_answer=0 WHERE thread_id=?', [$idUtas]);
        BasisData::jalankan('UPDATE forum_replies SET is_best_answer=1 WHERE id=?', [$idBalasan]);
    }

    public static function tambahJumlahDilihat(int $id): void
    {
        BasisData::jalankan('UPDATE forum_threads SET views=views+1 WHERE id=?', [$id]);
    }

    public static function hapusUtas(int $id): void { BasisData::jalankan('DELETE FROM forum_threads WHERE id=?', [$id]); }
}

class ModelPengumuman
{
    public static function ambilGlobal(): array
    {
        return BasisData::ambilSemua(
            'SELECT a.*,u.name AS nama_pembuat FROM announcements a JOIN users u ON a.created_by=u.id
             WHERE a.is_global=1 ORDER BY a.created_at DESC LIMIT 10'
        );
    }

    public static function ambilBerdasarkanMataKuliah(int $idMataKuliah): array
    {
        return BasisData::ambilSemua(
            'SELECT a.*,u.name AS nama_pembuat FROM announcements a JOIN users u ON a.created_by=u.id
             WHERE a.course_id=? ORDER BY a.created_at DESC', [$idMataKuliah]
        );
    }

    public static function buat(array $data): void
    {
        BasisData::jalankan(
            'INSERT INTO announcements (title,content,course_id,is_global,created_by) VALUES (?,?,?,?,?)',
            [trim($data['title']), trim($data['content']), $data['course_id']??null, $data['is_global']??0, $data['created_by']]
        );
    }

    public static function hapus(int $id): void { BasisData::jalankan('DELETE FROM announcements WHERE id=?', [$id]); }
}

class ModelKalender
{
    public static function ambilSemua(): array
    {
        return BasisData::ambilSemua(
            'SELECT e.*,u.name AS nama_pembuat FROM calendar_events e
             JOIN users u ON e.created_by=u.id ORDER BY e.start_date'
        );
    }

    public static function buat(array $data): void
    {
        BasisData::jalankan(
            'INSERT INTO calendar_events (title,description,event_type,start_date,end_date,color,created_by) VALUES (?,?,?,?,?,?,?)',
            [trim($data['title']), trim($data['description']??''), $data['event_type']??'event',
             $data['start_date'], $data['end_date']?:null, $data['color']??'#4f8ef0', $data['created_by']]
        );
    }

    public static function hapus(int $id): void { BasisData::jalankan('DELETE FROM calendar_events WHERE id=?', [$id]); }
}

class ModelPemberitahuan
{
    public static function ambilBerdasarkanPengguna(int $idPengguna, int $batas = 30): array
    {
        return BasisData::ambilSemua(
            'SELECT * FROM notifications WHERE user_id=? ORDER BY created_at DESC LIMIT ?',
            [$idPengguna, $batas]
        );
    }

    public static function hitungBelumDibaca(int $idPengguna): int
    {
        $b = BasisData::ambilSatu(
            'SELECT COUNT(*) AS jml FROM notifications WHERE user_id=? AND is_read=0', [$idPengguna]
        );
        return (int)($b['jml'] ?? 0);
    }

    public static function tandaiSudahDibaca(int $idPengguna): void
    {
        BasisData::jalankan('UPDATE notifications SET is_read=1 WHERE user_id=?', [$idPengguna]);
    }

    public static function hapus(int $id): void { BasisData::jalankan('DELETE FROM notifications WHERE id=?', [$id]); }

    public static function buat(int $idPengguna, string $judul, string $pesan, string $jenis = 'info', string $tautan = ''): void
    {
        BasisData::jalankan(
            'INSERT INTO notifications (user_id,title,message,type,link) VALUES (?,?,?,?,?)',
            [$idPengguna, $judul, $pesan, $jenis, $tautan]
        );
    }
}
