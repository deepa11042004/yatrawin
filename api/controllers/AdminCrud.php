<?php
declare(strict_types=1);

/** Config-driven CRUD used by most admin resources. */
final class AdminCrud {
    /** @param array $d keys: table, list(sql select using alias m), search[], filters[param=>column], order, rules[], bools[], defaults[], slug[source], load(row):row, after(id,input,isCreate), before(input,isCreate,id):input, deletable */
    public function __construct(private array $d) {}

    public function list(Request $r): void {
        $d = $this->d; $where = ['1=1']; $p = [];
        if (($q = trim((string) $r->input('q', ''))) !== '' && !empty($d['search'])) {
            $where[] = '(' . implode(' OR ', array_map(fn($c) => "$c LIKE ?", $d['search'])) . ')';
            foreach ($d['search'] as $_) $p[] = "%$q%";
        }
        foreach ($d['filters'] ?? [] as $param => $col) {
            $val = $r->input($param);
            if ($val !== null && $val !== '') { $where[] = "$col = ?"; $p[] = $val; }
        }
        if (($from = $r->input('date_from')) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $from)) { $where[] = 'DATE(m.created_at) >= ?'; $p[] = $from; }
        if (($to = $r->input('date_to')) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $to)) { $where[] = 'DATE(m.created_at) <= ?'; $p[] = $to; }
        $w = implode(' AND ', $where);
        $page = max(1, (int) $r->input('page', 1)); $per = 15; $off = ($page - 1) * $per;
        $total = (int) Db::val("SELECT COUNT(*) FROM ({$d['list']} WHERE $w) x", $p);
        $rows = Db::all("{$d['list']} WHERE $w ORDER BY {$d['order']} LIMIT $per OFFSET $off", $p);
        Response::success($rows, 'Request completed successfully', 200, ['total' => $total, 'page' => $page, 'pages' => (int) ceil($total / $per), 'per_page' => $per]);
    }

    public function show(Request $r): void {
        $row = Db::one("SELECT * FROM `{$this->d['table']}` WHERE id=?", [(int) $r->params['id']]);
        if (!$row) Response::error('Record not found', 404);
        if (isset($this->d['load'])) $row = ($this->d['load'])($row);
        Response::success($row);
    }

    private function collect(Request $r, bool $isCreate, ?int $id = null): array {
        $d = $this->d;
        $v = Validator::make($r->body, $d['rules']);
        $v->abort();
        $data = $v->data;
        foreach ($d['bools'] ?? [] as $b) $data[$b] = !empty($r->body[$b]) && $r->body[$b] !== 'false' && $r->body[$b] !== '0' ? 1 : 0;
        foreach ($d['defaults'] ?? [] as $k => $def) if ($data[$k] === null) $data[$k] = $def;
        if (isset($d['slug'])) {
            $given = trim((string) ($r->body['slug'] ?? ''));
            $data['slug'] = unique_slug($d['table'], $given !== '' ? $given : (string) ($data[$d['slug']] ?? 'item'), $id);
        }
        if (isset($d['before'])) $data = ($d['before'])($data, $r->body, $isCreate, $id);
        return $data;
    }

    public function create(Request $r): void {
        $data = $this->collect($r, true);
        $pdo = Db::pdo(); $pdo->beginTransaction();
        try {
            $id = Db::insert($this->d['table'], $data);
            if (isset($this->d['after'])) ($this->d['after'])($id, $r->body, true);
            $pdo->commit();
        } catch (Throwable $e) { if ($pdo->inTransaction()) $pdo->rollBack(); throw $e; }
        Response::success(['id' => $id], 'Created successfully', 201);
    }

    public function update(Request $r): void {
        $id = (int) $r->params['id'];
        if (!Db::val("SELECT id FROM `{$this->d['table']}` WHERE id=?", [$id])) Response::error('Record not found', 404);
        $data = $this->collect($r, false, $id);
        $pdo = Db::pdo(); $pdo->beginTransaction();
        try {
            Db::update($this->d['table'], $id, $data);
            if (isset($this->d['after'])) ($this->d['after'])($id, $r->body, false);
            $pdo->commit();
        } catch (Throwable $e) { if ($pdo->inTransaction()) $pdo->rollBack(); throw $e; }
        Response::success(['id' => $id], 'Updated successfully');
    }

    public function delete(Request $r): void {
        $id = (int) $r->params['id'];
        if (isset($this->d['canDelete'])) ($this->d['canDelete'])($id);
        try {
            $n = Db::run("DELETE FROM `{$this->d['table']}` WHERE id=?", [$id]);
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') Response::error('This record is in use (for example by bookings) and cannot be deleted. Unpublish it instead.', 409);
            throw $e;
        }
        $n ? Response::success(null, 'Deleted successfully') : Response::error('Record not found', 404);
    }
}
