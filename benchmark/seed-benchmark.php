<?php

$manager = new MongoDB\Driver\Manager(
    'mongodb://127.0.0.1:27017'
);

$databases = [
    'clean_laravel_api_benchmark',
    'clean_symfony_api_benchmark'
];

$id = new MongoDB\BSON\ObjectId(
    '675000000000000000000001'
);

$email = 'benchmark@example.com';
$password = 'Benchmark2026!';

$hash = password_hash(
    $password,
    PASSWORD_BCRYPT,
    ['cost' => 12]
);

foreach ($databases as $database) {
    $namespace = $database . '.users';

    $bulk = new MongoDB\Driver\BulkWrite();

    $bulk->update(
        ['_id' => $id],
        [
            '$set' => [
                'name' => 'Usuario Benchmark',
                'email' => $email,
                'password' => $hash,
                'accessToken' => null
            ]
        ],
        ['upsert' => true]
    );

    $manager->executeBulkWrite(
        $namespace,
        $bulk
    );

    $query = new MongoDB\Driver\Query(
        ['_id' => $id]
    );

    $cursor = $manager->executeQuery(
        $namespace,
        $query
    );

    $users = $cursor->toArray();
    $user = $users[0];

    $info = password_get_info($user->password);

    echo json_encode([
        'database' => $database,
        'id' => (string) $user->_id,
        'email' => $user->email,
        'algorithm' => $info['algoName'],
        'cost' => $info['options']['cost'],
        'password_valid' => password_verify(
            $password,
            $user->password
        ),
        'same_hash' => $user->password === $hash,
        'access_token_null' => $user->accessToken === null
    ], JSON_PRETTY_PRINT) . PHP_EOL;
}
