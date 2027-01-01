<?php
class Artikel
{
    public const KATEGORI = ['Teknologi', 'Pendidikan', 'Olahraga', 'Lainnya'];

    public function __construct(private Database $db) {}

    private function filter(string $q, string $kategori): array
    {
        $where = [];
        $params = [];
        if ($q !== '') {
            $where[] = '(judul LIKE ? OR isi LIKE ?)';
            array_push($params, "%$q%", "%$q%");
        }
        if ($kategori !== '') {
            $where[] = 'kategori = ?';
            $params[] = $kategori;
        }
        return [$where ? ' WHERE ' . implode(' AND ', $where) : '', $params];
    }

    public function count(string $q, string $kategori): int
    {
        [$where, $params] = $this->filter($q, $kategori);
        return (int) $this->db->query("SELECT COUNT(*) FROM artikel$where", $params)->fetchColumn();
    }

    public function paginate(string $q, string $kategori, int $page, int $limit): array
    {
        [$where, $params] = $this->filter($q, $kategori);
        $offset = ($page - 1) * $limit;
        return $this->db->query("SELECT * FROM artikel$where ORDER BY id DESC LIMIT $limit OFFSET $offset", $params)->fetchAll();
    }

    public function find(int $id): ?array
    {
        return $this->db->query('SELECT * FROM artikel WHERE id = ?', [$id])->fetch() ?: null;
    }

    // $d berurutan: judul, kategori, isi
    public function save(array $d, int $id = 0): void
    {
        $params = [$d['judul'], $d['kategori'], $d['isi']];
        if ($id) {
            $params[] = $id;
            $this->db->query('UPDATE artikel SET judul = ?, kategori = ?, isi = ? WHERE id = ?', $params);
        } else {
            $this->db->query('INSERT INTO artikel (judul, kategori, isi) VALUES (?, ?, ?)', $params);
        }
    }

    public function delete(int $id): void
    {
        $this->db->query('DELETE FROM artikel WHERE id = ?', [$id]);
    }
}
