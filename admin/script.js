let sidebar = document.querySelector(".sidebar");
let sidebarBtn = document.querySelector(".sidebarBtn");

if (sidebar && sidebarBtn) {
    // Remember the collapsed state; start collapsed on small screens.
    let saved = localStorage.getItem("sidebarCollapsed");
    let collapsed = saved === null ? window.innerWidth <= 700 : saved === "1";
    sidebar.classList.toggle("active", collapsed);

    sidebarBtn.onclick = function () {
        let isCollapsed = sidebar.classList.toggle("active");
        localStorage.setItem("sidebarCollapsed", isCollapsed ? "1" : "0");
    };
}

function lout() {
    swal({
        title: "Are you sure?",
        text: "You are about to log out of the admin panel.",
        icon: "warning",
        buttons: true,
        dangerMode: true,
    }).then((willLogout) => {
        if (willLogout) {
            location.replace("../logout.php");
        }
    });
}
