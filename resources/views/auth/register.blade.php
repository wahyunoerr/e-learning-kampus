<!doctype html>
<html lang="en">
@include('layouts.css')

<body class="register-page bg-body-secondary">
    @include('sweetalert::alert')
    <div class="register-box">
        <div class="card card-outline card-dark">
            <div class="card-header">
                <a href="#" class="link-dark text-center link-offset-2 link-opacity-100 link-opacity-50-hover">
                    <h1 class="mb-0"><b>E</b>Learning Kampus</h1>
                </a>
            </div>
            <div class="card-body register-card-body">
                <p class="register-box-msg">Register a new account</p>
                <form id="registerForm">
                    <div class="input-group mb-1">
                        <div class="form-floating">
                            <input id="registerName" type="text" class="form-control" placeholder="" required />
                            <label for="registerName">Full Name</label>
                        </div>
                        <div class="input-group-text"><span class="bi bi-person"></span></div>
                    </div>
                    <div class="input-group mb-1">
                        <div class="form-floating">
                            <input id="registerEmail" type="email" class="form-control" placeholder="" required />
                            <label for="registerEmail">Email</label>
                        </div>
                        <div class="input-group-text"><span class="bi bi-envelope"></span></div>
                    </div>
                    <div class="input-group mb-1">
                        <div class="form-floating">
                            <input id="registerPassword" type="password" class="form-control" placeholder="" required />
                            <label for="registerPassword">Password</label>
                        </div>
                        <div class="input-group-text"><span class="bi bi-lock-fill"></span></div>
                    </div>
                    <div class="input-group mb-1">
                        <div class="form-floating">
                            <input id="registerPasswordConfirmation" type="password" class="form-control" placeholder=""
                                required />
                            <label for="registerPasswordConfirmation">Confirm Password</label>
                        </div>
                        <div class="input-group-text"><span class="bi bi-lock-fill"></span></div>
                    </div>
                    <div class="mb-3">
                        <label for="registerRole" class="form-label">Role</label>
                        <select id="registerRole" class="form-select" required>
                            <option value="">Select Role</option>
                            <option value="mahasiswa">Mahasiswa</option>
                            <option value="dosen">Dosen</option>
                        </select>
                    </div>
                    <div class="row">
                        <div class="col-12">
                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-dark">Register</button>
                            </div>
                        </div>
                        <div class="col-12 mt-2">
                            <div class="d-grid gap-2">
                                <a href="{{ route('login') }}" class="btn btn-outline-dark">Already have account?
                                    Login</a>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @include('layouts.script')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const waitForAxios = () => {
                if (typeof window.axios !== 'undefined') {
                    initRegister();

                    function initRegisterForm() {
                        document.getElementById('registerForm').addEventListener('submit', async function(e) {
                            e.preventDefault();

                            const formData = {
                                name: document.getElementById('registerName').value,
                                email: document.getElementById('registerEmail').value,
                                password: document.getElementById('registerPassword').value,
                                password_confirmation: document.getElementById(
                                    'registerPasswordConfirmation').value,
                                role: document.getElementById('registerRole').value
                            };

                            try {
                                const response = await window.axios.post('/auth/register',
                                formData);

                                localStorage.setItem('token', response.data.token);
                                localStorage.setItem('user', JSON.stringify(response.data.user));
                                window.axios.defaults.headers.common['Authorization'] =
                                    `Bearer ${response.data.token}`;

                                Swal.fire({
                                    icon: 'success',
                                    title: 'Registrasi Berhasil',
                                    text: response.data.message,
                                    timer: 1500
                                }).then(() => {
                                    window.location.href = '/dashboard';
                                });
                            } catch (error) {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Registrasi Gagal',
                                    text: error.response?.data?.message ||
                                        'Terjadi kesalahan'
                                });
                            }
                        });
                    }

                    function initRegister() {
                        initRegisterForm();
                    }
                } else {
                    setTimeout(waitForAxios, 50);
                }
            };
            waitForAxios();
        });
    </script>
</body>

</html>
