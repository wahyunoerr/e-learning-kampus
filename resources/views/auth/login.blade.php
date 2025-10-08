<!doctype html>
<html lang="en">
<!--begin::Head-->

@include('layouts.css')
<!--end::Head-->
<!--begin::Body-->

<body class="login-page bg-body-secondary">
    @include('sweetalert::alert')
    <div class="login-box">
        <div class="card card-outline card-dark">
            <div class="card-header">
                <a href="#" class="link-dark text-center link-offset-2 link-opacity-100 link-opacity-50-hover">
                    <h1 class="mb-0"><b>E</b>Learning Kampus</h1>
                </a>
            </div>
            <div class="card-body login-card-body">
                <p class="login-box-msg">Sign in to start your session</p>
                <form id="loginForm">
                    <div class="input-group mb-1">
                        <div class="form-floating">
                            <input id="loginEmail" type="email" class="form-control" placeholder="" required />
                            <label for="loginEmail">Email</label>
                        </div>
                        <div class="input-group-text"><span class="bi bi-envelope"></span></div>
                    </div>
                    <div class="input-group mb-1">
                        <div class="form-floating">
                            <input id="loginPassword" type="password" class="form-control" placeholder="" required />
                            <label for="loginPassword">Password</label>
                        </div>
                        <div class="input-group-text"><span class="bi bi-lock-fill"></span></div>
                    </div>
                    <div class="row">
                        <div class="col-12">
                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-dark">Sign In</button>
                            </div>
                        </div>
                        <div class="col-12 mt-2">
                            <div class="d-grid gap-2">
                                <a href="{{ route('register') }}" class="btn btn-outline-dark">Register</a>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <!-- /.login-card-body -->
        </div>
    </div>
    @include('layouts.script')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const waitForAxios = () => {
                if (typeof window.axios !== 'undefined') {
                    initLogin();

                    function initLoginForm() {
                        document.getElementById('loginForm').addEventListener('submit', async function(e) {
                            e.preventDefault();

                            const email = document.getElementById('loginEmail').value;
                            const password = document.getElementById('loginPassword').value;

                            try {
                                const response = await window.axios.post('/auth/login', {
                                    email: email,
                                    password: password
                                });

                                localStorage.setItem('token', response.data.token);
                                localStorage.setItem('user', JSON.stringify(response.data.user));
                                window.axios.defaults.headers.common['Authorization'] =
                                    `Bearer ${response.data.token}`;

                                Swal.fire({
                                    icon: 'success',
                                    title: 'Login Berhasil',
                                    text: response.data.message,
                                    timer: 1500
                                }).then(() => {
                                    window.location.href = '/dashboard';
                                });
                            } catch (error) {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Login Gagal',
                                    text: error.response?.data?.message ||
                                        'Terjadi kesalahan'
                                });
                            }
                        });
                    }

                    function initLogin() {
                        initLoginForm();
                    }
                } else {
                    setTimeout(waitForAxios, 50);
                }
            };
            waitForAxios();
        });
    </script>
</body>
<!--end::Body-->

</html>
