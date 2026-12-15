let sidebar = document.querySelector(".sidebar");
let sidebarBtn = document.querySelector(".sidebarBtn");

if (sidebar && sidebarBtn) {
    sidebarBtn.onclick = function () {
        sidebar.classList.toggle("active");
    };
}

function lout() {
    swal({
        title: "Are you sure?",
        text: "You are about to leave the system!",
        icon: "warning",
        buttons: true,
        dangerMode: true,
    }).then((willLogout) => {
        if (willLogout) {
            swal("You will be successfully log out from the system!", {
                icon: "success",
            }).then(() => location.replace("../logout.php"));
        } else {
            swal("You are still safely in the system!");
        }
    });
}
