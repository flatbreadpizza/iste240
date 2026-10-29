<?php
// Ricky Bills - ISTE240 Exercise 05

date_default_timezone_set('America/New_York');

// last modified date and time
class LastModified
{
    private $file;

    public function __construct($file)
    {
        $this->file = $file;
    }

    public function getStamp()
    {
        return date('l, F j, Y g:i:s A T', filemtime($this->file));
    }
}

// hit counter saved in MariaDB
class HitCounter
{
    private $page;
    private $hits = 0;
    private $online = false;

    public function __construct($page)
    {
        $this->page = $page;
    }

    public function countVisit()
    {
        // login is in db_config.php
        $config = __DIR__ . '/db_config.php';
        if (!file_exists($config)) {
            return;
        }
        include $config;

        mysqli_report(MYSQLI_REPORT_OFF);
        $conn = @new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        if ($conn->connect_error) {
            return;
        }

        $conn->query("UPDATE counter SET hits = hits + 1 WHERE page = '" . $this->page . "'");

        // first visit makes the row
        if ($conn->affected_rows == 0) {
            $conn->query("INSERT INTO counter (page, hits) VALUES ('" . $this->page . "', 1)");
        }

        $result = $conn->query("SELECT hits FROM counter WHERE page = '" . $this->page . "'");
        if ($result && $result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $this->hits = $row['hits'];
            $this->online = true;
        }

        $conn->close();
    }

    // text for the footer
    public function getText()
    {
        if ($this->online == false) {
            return 'Hit counter offline';
        }
        return 'Page visits: ' . $this->hits;
    }
}
?>
