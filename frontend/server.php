#!/usr/bin/env php
<?php
/**
 * Servidor Frontend - Sistema de Investimentos
 * Porta: 8080
 * 
 * Este servidor serve apenas arquivos estáticos (HTML, CSS, JS)
 * Todas as requisições de API são feitas para o backend na porta 8000
 */

$host = '127.0.0.1';
$port = 8080;
$documentRoot = __DIR__ . '/public';

echo "==========================================\n";
echo "  Servidor Frontend - Investimentos\n";
echo "==========================================\n";
echo "Servidor rodando em: http://$host:$port\n";
echo "Diretório: $documentRoot\n";
echo "Backend API: http://localhost:8000/api\n";
echo "==========================================\n";
echo "Pressione Ctrl+C para parar o servidor\n\n";

// Iniciar servidor PHP embutido
chdir($documentRoot);
$command = sprintf(
    'php -S %s:%d -t %s',
    escapeshellarg($host),
    $port,
    escapeshellarg($documentRoot)
);

passthru($command);
