<?php
include("../Models/Mutilisateur.php");
include("../config/Database.php");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    try {
        $database = new Database();
        $db = $database->connect();
        $user = new User($db);

        if (isset($_POST['enregistre'])) {
            $nom = htmlspecialchars($_POST['nom']);
            $email = htmlspecialchars($_POST['email']);
            $password = htmlspecialchars($_POST['password']);
            $confirm_password = sha1($_POST['confirm_password']);

            $user->setNom($nom);
            $user->setEmail($email);
            $user->setMdp($password);

            if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $reqmail = $user->read_users_by_email($email);
                $mailexist = $reqmail->rowCount();

                if ($mailexist == 0) {
                    if (sha1($password) === $confirm_password) {
                        if ($user->register_user()) {
                            echo "<script>
                                alert('✅ Enregistré avec succès !');
                                window.location.href = '../Views/register.php';
                            </script>";
                            exit();
                        } else {
                            echo "<script>
                                alert('❌ Échec de l\\'enregistrement.');
                                window.location.href = '../Views/register.php';
                            </script>";
                            exit();
                        }
                    } else {
                        echo "<script>
                            alert('❌ Les mots de passe ne correspondent pas.');
                            window.location.href = '../Views/register.php';
                        </script>";
                        exit();
                    }
                } else {
                    echo "<script>
                        alert('❌ Cet email est déjà utilisé.');
                        window.location.href = '../Views/register.php';
                    </script>";
                    exit();
                }
            } else {
                echo "<script>
                    alert('❌ Email invalide.');
                    window.location.href = '../Views/register.php';
                </script>";
                exit();
            }
        }
    } catch (PDOException $e) {
        echo "<script>
            alert('Erreur : " . addslashes($e->getMessage()) . "');
            window.location.href = '../Views/register.php';
        </script>";
        exit();
    }
}
?>
