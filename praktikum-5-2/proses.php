<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["name"];
    $email = $_POST["email"];
    if (empty($name) || empty($email)) {
        echo "Please fill in all fields.";
    } else {
        $sanitizedName = htmlspecialchars($name);
        $sanitizedEmail = htmlspecialchars($email);
        $data = "Name: " . $sanitizedName . ", Email: " . $sanitizedEmail . "\n";
        $filename = "isi_form.txt";
        $file = fopen($filename, "a");
        if ($file) {
            fwrite($file, $data);
            fclose($file);
            echo "Data saved successfully.";
        } else {
            echo "Error saving data to file.";
        }
    }
}
?>