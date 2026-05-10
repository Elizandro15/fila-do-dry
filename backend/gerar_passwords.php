<?php
// ============================================================
//  Fila do Dry — Gerador de Utilizadores Demo
//  Abre este ficheiro no browser: localhost/fila-do-dry/backend/gerar_passwords.php
//  Só precisas de correr UMA vez depois de criar a base de dados
// ============================================================

require_once __DIR__ . '/config/database.php';

$users = [
    ['Admin Dry',           'admin@dry.ao',     'admin123', 'admin'],
    ['Operador Caixa',      'caixa@dry.ao',     'caixa123', 'cashier'],
    ['Elizandro Goncalves', 'elizandro@dry.ao', '123456',   'student'],
];

$db = getDB();
$inserted = 0;

foreach ($users as [$name, $email, $pass, $role]) {
    $hash = password_hash($pass, PASSWORD_BCRYPT);
    $stmt = $db->prepare("INSERT IGNORE INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
    $stmt->execute([$name, $email, $hash, $role]);
    if ($stmt->rowCount() > 0) $inserted++;
}

echo "<h2>Fila do Dry — Setup concluido!</h2>";
echo "<p>$inserted utilizador(es) criado(s).</p>";
echo "<ul>
    <li>admin@dry.ao / admin123 (Admin)</li>
    <li>caixa@dry.ao / caixa123 (Operador de Caixa)</li>
    <li>elizandro@dry.ao / 123456 (Estudante)</li>
</ul>";
echo "<p><a href='../frontend/index.html'>Ir para o site &rarr;</a></p>";
echo "<p style='color:red'><strong>Apaga este ficheiro depois de usar!</strong></p>";
