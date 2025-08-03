<?php
/**
 * Step 1: Where is Session Data Stored? PHP vs. MERN Analogy
 * This example explains where session data is stored in PHP and MERN stack apps.
 */

// 1. Start a PHP session (creates or resumes a session, sets a session cookie in the browser)
session_start(); // In Express.js, this is like app.use(session({...})) to enable sessions

// 2. Store data in the session (data is stored on the server in PHP, not in the browser)
$_SESSION['user_name'] = 'John Doe'; // In MERN: req.session.user_name = 'John Doe'
$_SESSION['user_id'] = 123;          // In MERN: req.session.user_id = 123
$_SESSION['login_time'] = time();    // In MERN: req.session.login_time = Date.now()

// 3. Display session data
echo "<h2>Step 1: Where is Session Data Stored?</h2>";
echo "<p><strong>PHP Session ID:</strong> " . session_id() . "</p>";
echo "<p class='text-gray-700 text-sm'>
    When you call <span class='font-mono'>session_start()</span>, PHP automatically generates a unique session ID if one does not already exist for this browser. 
    This session ID is sent to the browser and stored in a cookie (usually named <span class='font-mono'>PHPSESSID</span>). 
    The session ID stays the same on page refresh, as long as the session cookie is present and valid. 
    Each user gets a unique session ID.
</p>";
echo "<p><strong>User Name:</strong> " . $_SESSION['user_name'] . "</p>";
echo "<p><strong>User ID:</strong> " . $_SESSION['user_id'] . "</p>";
echo "<p><strong>Login Time:</strong> " . date('Y-m-d H:i:s', $_SESSION['login_time']) . "</p>";

// 4. Check if user is "logged in"
if (isset($_SESSION['user_id'])) {
    echo "<p class='text-green-600'>✅ User is logged in! (PHP: \$_SESSION['user_id'] exists, MERN: req.session.user_id exists)</p>";
} else {
    echo "<p class='text-red-600'>❌ User is not logged in! (No session data)</p>";
}

// 5. Clear session data (logout)
if (isset($_GET['logout'])) {
    session_destroy();
    echo "<p class='text-blue-600'>🔓 Session destroyed (logged out)</p>";
}
?>

<h3>Where is Session Data Stored?</h3>
<ul class="list-disc pl-6">
    <li>
        <strong>PHP:</strong> Only the <span class="font-mono">session_id()</span> (a unique identifier) is stored in a cookie in the browser.
        <br>
        <span class="text-gray-700">All actual session data (<span class="font-mono">$_SESSION</span>) is stored on the server, mapped to the session ID.</span>
    </li>
    <li>
        <strong>MERN/Express.js:</strong> By default, only the session ID (e.g., <span class="font-mono">connect.sid</span>) is stored in a cookie.
        <br>
        <span class="text-gray-700">Session data (<span class="font-mono">req.session</span>) is stored on the server (memory, Redis, DB, etc.).</span>
    </li>
    <li>
        <strong>Browser Storage:</strong> If you use <span class="font-mono">localStorage</span> or <span class="font-mono">sessionStorage</span> in MERN, data is stored in the browser, but this is separate from server sessions.
    </li>
</ul>

<p class="mt-4">
    <a href="?logout=1" class="text-blue-700 underline">Test Logout</a>
    |
    <a href="step1_basic_session.php" class="text-blue-700 underline">Refresh Page</a>
</p>