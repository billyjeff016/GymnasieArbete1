<?php

require_once 'connection.php';

function insertForumpost($username, $message) {
    $sql = "insert into forum (username, message) values (:username, :msg)";

    global $GymnasieArbete;

    $stmt = $GymnasieArbete->prepare($sql);

    $stmt->bindValue(':username', $username);
    $stmt->bindValue(':msg', $message);

    if ($stmt->execute()) {
        return true;
    } else {
        return false;
    }
}

function getForumPosts() {
    $sql = "select * from GymnasieArbete order by time desc";

    global $GymnasieArbete;
    $stmt = $GymnasieArbete->prepare($sql);
    $stmt->execute();
    return $stmt;
}

function searchMessages($search) {
    global $GymnasieArbete;
    $sql = "SELECT * FROM GymnasieArbete
        WHERE username = :search
            ORDER BY time DESC";
    $stmt = $GymnasieArbete->prepare($sql);
    $stmt->bindValue(':search', $search);
    $stmt->execute();
    return $stmt;
}

function login($username, $password) {
    global $GymnasieArbete;
    $sql = "SELECT LösenordHash FROM Användare WHERE AnvändareSmekNamn = :username";
    $stmt = $GymnasieArbete->prepare($sql);
    $stmt->bindValue(':username', $username);
    $stmt->execute();
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    return $user && password_verify($password, $user['LösenordHash']);
}
    function getUserInfo($username) {
    global $GymnasieArbete;
    $sql = "SELECT * FROM Användare WHERE AnvändareSmekNamn = :username";
    $stmt = $GymnasieArbete->prepare($sql);
    $stmt->bindValue(':username', $username);
    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function addUser($felt) {
            global $GymnasieArbete;
    $sql = "INSERT INTO Användare(AnvändareSmekNamn, Namn, Email, LösenordHash) VALUES (:username, :name, :email, :password)";
    $stmt = $GymnasieArbete->prepare($sql);

    $stmt->bindValue(':username', $felt['username']);
    $stmt->bindValue(':name', $felt['name']);
    $stmt->bindValue(':email', $felt['email']);
    $stmt->bindValue(':password', $felt['password']);

    try {
        $stmt->execute();
        return true;
    } catch (Exception $e) {
        echo "Error: The name or email already exists or are invalid. Please choose a different one.";
        return false;
    }
    }
    function updateUser($username, $name, $email, $password) {
    global $GymnasieArbete;
    $sql = "UPDATE Användare SET Namn = :name, Email = :email, LösenordHash = :password WHERE AnvändareSmekNamn = :username";
    $stmt = $GymnasieArbete->prepare($sql);
    $stmt->bindValue(':username', $username);
    $stmt->bindValue(':name', $name);
    $stmt->bindValue(':email', $email);
    $stmt->bindValue(':password', $password);
    try {
        return $stmt->execute();
    } catch (Exception $e) {
        echo "Error: The name or email already exists or are invalid. Please choose a different one.";
        return false;
    }
}
/*if ($stmt->execute()) {
    return true;
} else {
    return false;
}
}*/
function LäggSpel($gameName, $releaseDate, $storageSize, $storageUnit)
{
    global $forum;

    $sql = "INSERT INTO Spel
            (Spel_Namn, Utgivningsdatum, LagringStorlek, LagringsEnhet)
            VALUES
            (:gameName, :releaseDate, :storageSize, :storageUnit)";

    $stmt = $forum->prepare($sql);

    $stmt->bindValue(':gameName', $gameName);
    $stmt->bindValue(':releaseDate', $releaseDate);
    $stmt->bindValue(':storageSize', $storageSize);
    $stmt->bindValue(':storageUnit', $storageUnit);

    return $stmt->execute();
}

function HämtaSpel()
{
    global $forum;

    $sql = "SELECT SpelID, Spel_Namn, Utgivningsdatum,
                   LagringStorlek, LagringsEnhet
            FROM Spel
            ORDER BY Spel_Namn ASC";

    return $forum->query($sql);
}

function SökSpel($search)
{
    global $forum;

    $sql = "SELECT SpelID, Spel_Namn, Utgivningsdatum,
                   LagringStorlek, LagringsEnhet
            FROM Spel
            WHERE Spel_Namn LIKE :search
            ORDER BY Spel_Namn ASC";

    $stmt = $forum->prepare($sql);
    $stmt->bindValue(':search', '%' . $search . '%');
    $stmt->execute();

    return $stmt;
}