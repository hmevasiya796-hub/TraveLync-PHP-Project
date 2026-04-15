window.onload = function () {
    let loggedin = localStorage.getItem("isloggedin");
    let username = localStorage.getItem("username");

    if (loggedin === "true") {
        document.getElementById('guste_nav').style.display = "none";
        let logoutDiv = document.getElementById('logout');
        logoutDiv.style.display = "flex";
        let welcomeEl = document.getElementById('nav_username');
        if (welcomeEl && username) welcomeEl.textContent = "Hi, " + username;
    } else {
        document.getElementById('guste_nav').style.display = "flex";
        document.getElementById('logout').style.display = "none";
    }
};

function logout() {
    localStorage.removeItem("isloggedin");
    localStorage.removeItem("username");
    window.location.href = "login.php";
}

function book() {
    let overlay = document.getElementById('payment_success_overlay');
    if (overlay) {
        overlay.classList.add('active');
    } else {
        window.location.href = "mybooking_upcoming.php";
    }
}

function closeModal() {
    let overlay = document.getElementById('payment_success_overlay');
    if (overlay) overlay.classList.remove('active');
    window.location.href = "mybooking_upcoming.php";
}
