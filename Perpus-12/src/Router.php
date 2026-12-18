<?php
class Router {
    private array $routes = [];
    public function get(string $path, callable $aksi): void { $this->routes['GET'][$path] = $aksi; }
    public function post(string $path, callable $aksi): void { $this->routes['POST'][$path] = $aksi; }
    public function jalan(): void {
        $aksi = $this->routes[$_SERVER['REQUEST_METHOD']][$_GET['r'] ?? 'anggota'] ?? null;
        if (!$aksi) { http_response_code(404); exit('Halaman tidak ditemukan'); }
        $aksi();
    }
}
