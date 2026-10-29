<?php
/*****************************************************************************
    ex05_footer.php
    Ricky Bills - ISTE240 Exercise 05
    Two footer objects: LastModified and HitCounter
*****************************************************************************/

date_default_timezone_set('America/New_York');

// date and time the page file was last changed on the server
class LastModified
{
    private $file;

    public function __construct($file)
    {
        $this->file = $file;
    }

    public function getStamp()
    {
        return date('l, F j, Y \a\t g:i:s A T', filemtime($this->file));
    }

    // machine readable version for the <time> tag
    public function getIso()
    {
        return date('c', filemtime($this->file));
    }
}

// adds one to the "counter" table on every page request, then reads the total
class HitCounter
{
    private $page;
    private $hits = null;

    public function __construct($page)
    {
        $this->page = $page;
    }

    public function countVisit()
    {
        // db_config.php holds the login and is kept out of git
        $config = __DIR__ . '/db_config.php';
        if (!is_file($config)) {
            return;
        }
        require_once $config;

        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

        try {
            // short timeout so a server without the database doesn't hang the page
            $db = mysqli_init();
            $db->options(MYSQLI_OPT_CONNECT_TIMEOUT, 3);
            $db->real_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

            $add = $db->prepare('UPDATE counter SET hits = hits + 1 WHERE page = ?');
            $add->bind_param('s', $this->page);
            $add->execute();

            // first visit ever: make the row
            if ($add->affected_rows === 0) {
                $first = $db->prepare('INSERT INTO counter (page, hits) VALUES (?, 1)');
                $first->bind_param('s', $this->page);
                $first->execute();
            }

            $get = $db->prepare('SELECT hits FROM counter WHERE page = ? LIMIT 1');
            $get->bind_param('s', $this->page);
            $get->execute();
            $get->bind_result($total);
            if ($get->fetch()) {
                $this->hits = (int) $total;
            }

            $db->close();
        } catch (mysqli_sql_exception $e) {
            error_log('Exercise 05 hit counter: ' . $e->getMessage());
        }
    }

    // text for the footer; null hits means the database could not be reached
    public function getText()
    {
        if ($this->hits === null) {
            return 'Hit counter offline';
        }
        return 'This page has been visited ' . number_format($this->hits) . ($this->hits === 1 ? ' time' : ' times');
    }
}
?>
