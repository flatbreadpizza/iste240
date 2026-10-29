<?php
/*****************************************************************************
    ex05_footer.php
    Ricky Bills - ISTE240 Exercise 05
    Footer objects: last modified stamp + MariaDB hit counter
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

    // null means the database could not be reached
    public function getHits()
    {
        return $this->hits;
    }
}

// puts the two objects above together into the footer html
class PageFooter
{
    private $modified;
    private $counter;
    private $page;

    public function __construct($file, $page)
    {
        $this->page = $page;
        $this->modified = new LastModified($file);
        $this->counter = new HitCounter($page);
        $this->counter->countVisit();
    }

    private function hitText()
    {
        $hits = $this->counter->getHits();
        if ($hits === null) {
            return 'Hit counter offline';
        }
        return 'This page has been visited ' . number_format($hits) . ($hits === 1 ? ' time' : ' times');
    }

    public function render()
    {
        // validators can't reach web01, so they check the banjo copy
        $pageUrl = rawurlencode('https://people.rit.edu/~rdb9783/iste240/' . $this->page);

        $html  = "        <footer class=\"page-footer\">\n";
        $html .= "            <p>Ricky Bills; <a href=\"mailto:rdb9783@rit.edu\">rdb9783@rit.edu</a></p>\n";
        $html .= "            <p class=\"updated\">\n";
        $html .= "                <img src=\"images/updated_small.gif\" alt=\"Updated\" width=\"54\" height=\"15\">\n";
        $html .= "                Last modified: <time datetime=\"" . $this->modified->getIso() . "\">"
               . htmlspecialchars($this->modified->getStamp()) . "</time>\n";
        $html .= "            </p>\n";
        $html .= "            <p class=\"hits\">" . htmlspecialchars($this->hitText()) . "</p>\n";
        $html .= "            <div class=\"validators\">\n";
        $html .= "                <a href=\"https://validator.w3.org/nu/?doc=" . $pageUrl . "\" target=\"_blank\" rel=\"noopener\" title=\"Validate this page's HTML\">\n";
        $html .= "                    <img id=\"htmlvalid\" src=\"images/html5-icon_small_blue.png\" alt=\"W3C HTML validator\" width=\"40\" height=\"40\"\n";
        $html .= "                        onmouseover=\"change('htmlvalid','images/html5-icon_small_orange.png')\"\n";
        $html .= "                        onmouseout=\"change('htmlvalid','images/html5-icon_small_blue.png')\">\n";
        $html .= "                </a>\n";
        $html .= "                <a href=\"https://jigsaw.w3.org/css-validator/validator?uri=" . $pageUrl . "\" target=\"_blank\" rel=\"noopener\" title=\"Validate this page's CSS\">\n";
        $html .= "                    <img id=\"cssvalid\" src=\"images/css-validator-icon_transparent_black_and_white.png\" alt=\"W3C CSS validator\" width=\"40\" height=\"40\"\n";
        $html .= "                        onmouseover=\"change('cssvalid','images/css-validator-icon_transparent_black_and_white_over.png')\"\n";
        $html .= "                        onmouseout=\"change('cssvalid','images/css-validator-icon_transparent_black_and_white.png')\">\n";
        $html .= "                </a>\n";
        $html .= "            </div>\n";
        $html .= "        </footer>\n";

        return $html;
    }
}
?>
