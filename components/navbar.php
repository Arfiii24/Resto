<style>
    nav {
        background-color: rgba(0, 121, 107, 0.9);
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 12px 30px;
        box-shadow: 0 3px 10px rgba(0, 0, 0, 0.2);
        position: sticky;
        top: 0;
        z-index: 100;
    }

    .logo img {
        width: 65px;
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    }

    nav ul {
        list-style: none;
        display: flex;
        gap: 30px;
    }

    nav ul li a {
        color: #b2dfdb;
        text-decoration: none;
        font-weight: 600;
        font-size: 1.15rem;
        padding: 10px 16px;
        border-radius: 10px;
        transition: all 0.3s ease;
        box-shadow: inset 0 0 0 0 #1de9b6;
    }

    nav ul li a.active,
    nav ul li a:hover {
        background-color: #1de9b6;
        color: #004d40;
        box-shadow: 0 6px 15px rgba(29, 233, 182, 0.7);
    }
</style>
<nav>
    <div class="logo">
        <a href="home.html">
            <img src="http://localhost/restoran/images/logo.jpg" alt="Logo Resto Magrib">
        </a>
    </div>
    <ul>
        <li><a href="http://localhost/restoran/">Home</a></li>
        <li><a href="http://localhost/restoran/Menu/">Menu</a></li>
        <li><a href="http://localhost/restoran//Order/">Order</a></li>
    </ul>
</nav>