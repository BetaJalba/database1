<!DOCTYPE html>
<html>
    <head>
    </head>
    <body>
        <p>Database Militare</p>
        <form target="" method="post">
            <label for="request">Inserisci comando</label>
            <input type="text" id="request" name="request" required>
            <br>
            <label for="nomedb">Inserisci nome del db (se esiste):</label>
            <input type="text" id="nomedb" name="dbname">
            <br><br>
            <input type="radio" id="ddl" name="type" value="ddl" required>
            <label for="ddl">DDL</label>
            <br>
            <input type="radio" id="dml" name="type" value="dml" required>
            <label for="dml">DML</label>
            <br><br>
            <input type="submit">
            <br><br>
        </form>

        <?php
            $username = 'root';
            $password = '';
            $endpoint = 'localhost';
            
            $conn = new mysqli($endpoint, $username, $password);

            if ($conn->connect_error) {
                die('Connection failed: ' . $conn -> connect_error);
            }

            if (!$_SERVER['REQUEST_METHOD'] == 'POST' OR !isset($_POST['request'])) {
                $conn -> close();
                return;
            }

            echo 'Connected successfully <br>';

            if (isset($_POST['dbname']) && $_POST['dbname'] != '')
                $conn -> select_db($_POST['dbname']);

            echo 'No database selected! <br>';

            $stmt = $conn -> prepare($_POST['request']);
            $stmt -> execute();
            $result = $stmt -> get_result();

            if ($result != false)
                echo 'Succesful statement execute! <br>';

            if ($_POST['type'] == 'dml')
                while ($row = $result -> fetch_row()) {
                    print_r($row);
                    echo '<br>';
                };

            $stmt -> close();
            $conn -> close();

            echo 'Statement & Connection closed!';
        ?>
    </body>
</html>