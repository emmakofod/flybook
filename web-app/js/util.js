var API_KEY = 'Flight%20booker%201.2%20plus%20edition';
var URL = 'http://localhost:8000/api/API.php?API_KEY='+API_KEY;
//var URL_STATUS = 'http://localhost:8000/cgi-bin/status_check.cgi?';
var URL_STATUS = 'http://localhost:8000/cgi-bin/status_check?';


// XSS protection (escape html)
function escapeHtml(s) {
    return String(s).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;').replace(/'/g, '&#39;');
}