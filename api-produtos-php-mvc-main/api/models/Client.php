<?php

namespace api\models;

use api\core\Database;
use PDO;

class Client {

    public static function findAll() {

        $conn = new Database();

        $result = $conn->executeQuery(
            'SELECT * FROM cliente'
        );

        return $result->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function findById(int $id) {

        $conn = new Database();

        $result = $conn->executeQuery(
            'SELECT * FROM cliente WHERE id = :ID',
            [
                ':ID' => $id
            ]
        );

        return $result->fetch(PDO::FETCH_ASSOC);
    }

    public static function updateById(int $id, array $data) {

        $conn = new Database();

        return $conn->executeQuery(
            'UPDATE cliente
             SET
                nome = :NOME,
                email = :EMAIL,
                telefone = :TELEFONE
             WHERE id = :ID',
            [
                ':NOME' => $data['nome'],
                ':EMAIL' => $data['email'],
                ':TELEFONE' => $data['telefone'],
                ':ID' => $id
            ]
        );
    }

    public static function deleteById(int $id) {

        $conn = new Database();

        return $conn->executeQuery(
            'DELETE FROM cliente
             WHERE id = :ID',
            [
                ':ID' => $id
            ]
        );
    }
}