<nav class="app-header navbar navbar-expand bg-dark-subtle" data-bs-theme="dark">
    <div class="container-fluid">
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button">
                    <i class="bi bi-list"></i>
                </a>
            </li>
        </ul>
        <ul class="navbar-nav ms-auto">
            <li class="nav-item dropdown user-menu">
                <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                    <img src="{{ asset('assets/img/user2-160x160.jpg') }}" class="user-image rounded-circle shadow"
                        alt="User Image" />
                    <span class="d-none d-md-inline" id="navUserName">Guest</span>
                </a>
                <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-end">
                    <li class="user-header text-bg-dark-subtle">
                        <img src="{{ asset('assets/img/user2-160x160.jpg') }}" class="rounded-circle shadow"
                            alt="User Image" />
                        <p>
                            <span id="userDisplayName">Guest</span>
                            <small id="userDisplayRole">User</small>
                        </p>
                    </li>
                    <li class="user-body">
                        <a href="#" class="btn btn-default btn-flat">Profile</a>
                    </li>
                    <li class="user-footer">
                        <a href="#" class="btn bg-light-subtle btn-flat float-end" id="logoutBtn">Sign out</a>
                    </li>
                </ul>
            </li>
        </ul>
    </div>
</nav>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const user = JSON.parse(localStorage.getItem('user'));
        if (user) {
            document.getElementById('navUserName').textContent = user.name || 'Guest';
            document.getElementById('userDisplayName').textContent = user.name || 'Guest';

            if (user.roles && user.roles.length > 0) {
                const roleName = user.roles[0].name;
                document.getElementById('userDisplayRole').textContent = roleName.charAt(0).toUpperCase() +
                    roleName.slice(1);
            }
        }

        const logoutBtn = document.getElementById('logoutBtn');
        if (logoutBtn) {
            logoutBtn.addEventListener('click', function(e) {
                e.preventDefault();

                Swal.fire({
                    title: 'Konfirmasi Logout',
                    text: 'Apakah Anda yakin ingin keluar?',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Ya, Logout',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        const waitForAxios = () => {
                            if (typeof window.axios !== 'undefined') {
                                window.axios.post('/auth/logout')
                                    .then(response => {
                                        localStorage.removeItem('token');
                                        localStorage.removeItem('user');
                                        delete window.axios.defaults.headers.common[
                                            'Authorization'];

                                        Swal.fire({
                                            icon: 'success',
                                            title: 'Logout Berhasil',
                                            text: 'Anda telah keluar dari sistem',
                                            timer: 1500,
                                            showConfirmButton: false
                                        }).then(() => {
                                            window.location.href = '/login';
                                        });
                                    })
                                    .catch(error => {
                                        localStorage.removeItem('token');
                                        localStorage.removeItem('user');
                                        delete window.axios.defaults.headers.common[
                                            'Authorization'];
                                        window.location.href = '/login';
                                    });
                            } else {
                                setTimeout(waitForAxios, 50);
                            }
                        };
                        waitForAxios();
                    }
                });
            });
        }
    });
</script>
