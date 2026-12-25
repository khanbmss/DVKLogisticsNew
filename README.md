# DVK-HTMLVersion

## Contact form email

The contact and homepage quote forms submit to `send-mail.php`, which emails
submissions to `khanbmss@mail.com` using PHP's `mail()` function. Serve the site
through a PHP-enabled web server; opening the HTML files directly or using a
static-only host will not process submissions. The server must also have an
outgoing mail transport configured and allow the sender address
`info.bom@dvklogistics.com`.
 
