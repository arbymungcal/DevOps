<style>
    /* NAVBAR */
    .navbar {
        background: #1f2933;
        padding: 15px 0;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        z-index: 1000;
    }

    .nav-container {
        width: 90%;
        max-width: 1100px;
        margin: auto;
        display: flex;
        align-items: center;
    }

    .logo {
        color: #fff;
        font-size: 20px;
        font-weight: bold;
    }

    .nav-links {
        list-style: none;
        display: flex;
        gap: 25px;
        margin-left: 40px;
        flex-grow: 1;
    }

    .nav-links a {
        color: #fff;
        text-decoration: none;
        font-size: 15px;
    }

    .nav-links a:hover {
        color: #4CAF50;
    }

    .login-btn {
        background: #4CAF50;
        color: white;
        border: none;
        padding: 8px 18px;
        border-radius: 4px;
        cursor: pointer;
    }

    .login-btn:hover {
        background: #43a047;
    }
</style>

<nav class="navbar">
    <div class="nav-container">
        <div class="logo">CHIN</div>

        <ul class="nav-links">
            <li><a href="index.php">Home</a></li>
            <li><a href="enroll.php">Enroll Now</a></li>
            <li><a href="contactUs.php">Contact Us</a></li>
        </ul>

        <button class="login-btn" onclick="openLogin()">Login</button>
    </div>
</nav>