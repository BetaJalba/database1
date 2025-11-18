<!DOCTYPE html>
<html>
    <head>
    </head>
    <body>
        <p>Ciao</p>
        <form target="" method="post">
            <label for="request">Inserisci comando</label>
            <input type="text" id="request" name="request" require>
            <input type="submit">
        </form>

        <?php
            $username = "root";
            $password = "";
            $endpoint = "localhost";
            $dbname = "militare";
            
            $conn = mysqli_connect($endpoint, $username, $password);

            if ($conn->connect_error) {
                die("Connection failed: " . $conn->connect_error);
            }

            echo "Connected successfully";

            mysqli_select_db($dbname);

            if (!$_SERVER['REQUEST_METHOD'] == 'POST' OR !isset($_POST['request']))
                return;

            $result = mysqli_query($_POST['request']);

            if ($result) {
                echo "Query successful";
            } else {
                echo "Error with query or database connection: " . $conn->error;
            }

            while($row = mysql_fetch_array($result)) {
                echo $row['column_name'];
                echo print_r($row);       
            }
        ?>
        ?>
    </body>
</html>