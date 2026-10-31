# Exercise 5 upload steps

For my own use. Do not put this file in the zip or on the servers.

## Servers
- banjo is the dev server. The HTML and CSS validators can only reach banjo.
- web01 is the graded server. The MariaDB database and Adminer are on web01.
- Final URL: https://web01.gccis.rit.edu/~rdb9783/iste240/ass5.php

## Files for banjo and web01
Upload into the web folder for the account (public_html), inside an `iste240` folder.
Drag the files into the folder. Do not drag the folder itself.

| Folder | Files |
|---|---|
| iste240/ | ass5.php |
| iste240/includes/ | ex05_footer.php |
| iste240/scripts/ | EX05.js |
| iste240/styles/ | EX05.css |
| iste240/images/ | baseball-pitcher.gif, updated_small.gif, html5-icon_small_blue.png, html5-icon_small_orange.png, css-validator-icon_transparent_black_and_white.png, css-validator-icon_transparent_black_and_white_over.png |

The nav also links to index.html, ass2.html, ass3.html, ass4.html and dhtml.html.
Those pages should already be on the server.

## web01 only
1. Upload adminer.php to the web folder, open it in a browser, and log in (System: MySQL).
2. In Adminer open SQL command, paste sql/counter.sql, and click Execute.
3. Copy includes/db_config.sample.php to includes/db_config.php, fill in the real login, and upload it to iste240/includes/.
4. Delete adminer.php from the server when done.

banjo does not need db_config.php. The footer says "Hit counter offline" there.

## Do not upload
- sql folder, .git, .gitignore, .gitattributes, any zip, UPLOAD.md
- db_config.sample.php (the real login goes in db_config.php only)
- db_config.php in the zip (it has the password)

## Keep out of git
- includes/db_config.php is in .gitignore. Never commit a real password.

## Order
1. Upload includes, scripts, styles and images first, then ass5.php.
2. Open the page and reload it twice. The visit count should go up.
3. Check Edge, Chrome, Firefox and DuckDuckGo, on a phone and on a desktop.
4. Send the URL to another RIT student.
5. Finish every upload before submitting. Do not change any file on web01 after that.
6. Submit the zip in MyCourses with the full web01 URL in the comment.

## If something is stuck
- Cannot reach web01 or the VPN says access denied: email gccisit@rit.edu and tell the instructor or TA.
- Adminer login fails: the database login may be separate from the RIT login. Ask gccisit@rit.edu.
