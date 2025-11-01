import Swal from 'sweetalert2';

document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('examFormold');
    if (!form) return;

    form.addEventListener('submit', async function (e) {
        e.preventDefault();

        const selected = document.querySelector('input[name="exam_date_id"]:checked');
        if (!selected) {
            Swal.fire('Please select an exam date first.', '', 'warning');
            return;
        }

        const examDateId = selected.value;

        try {
            Swal.fire({
                title: 'Processing...',
                allowOutsideClick: false,
                didOpen: () => Swal.showLoading(),
            });

            const response = await fetch(form.dataset.registerUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': form.dataset.csrf
                },
                body: JSON.stringify({ exam_date_id: examDateId }),
            });

            const data = await response.json();
            Swal.close();

            if (data.status === 'same') {
                Swal.fire({
                    icon: 'info',
                    title: 'Already Registered!',
                    html: `${data.message}`,
                });
            } 
            else if (data.status === 'confirm') {
                Swal.fire({
                    title: 'Already Registered!',
                    html: `You are already registered for this exam on <b>${data.current_date}</b> (${data.current_time}).<br><br>Do you want to change your exam date?`,
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Yes, change it',
                    cancelButtonText: 'No, keep existing',
                    confirmButtonColor: '#4f46e5',
                }).then(async (result) => {
                    if (result.isConfirmed) {
                        Swal.fire({
                            title: 'Updating...',
                            text: 'Please wait while we update your exam date.',
                            allowOutsideClick: false,
                            didOpen: () => Swal.showLoading(),
                        });

                        const updateRes = await fetch(form.dataset.registerUrl, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': form.dataset.csrf
                            },
                            body: JSON.stringify({
                                exam_date_id: examDateId,
                                confirm_change: true
                            }),
                        });

                        const updateData = await updateRes.json();
                        Swal.close();

                        if (updateData.status === 'success') {
                            Swal.fire('Updated!', 'Your exam date has been changed successfully.', 'success')
                                .then(() => location.reload());
                        } else {
                            Swal.fire('Error', updateData.message || 'Something went wrong.', 'error');
                        }
                    }
                });
            } 
            else if (data.status === 'success') {
                Swal.fire('Success!', data.message || 'You have registered successfully.', 'success')
                    .then(() => location.reload());
            } 
            else {
                Swal.fire('Error', data.message || 'Something went wrong.', 'error');
            }
        } catch (error) {
            Swal.close();
            Swal.fire('Error', 'Unable to connect to server.', 'error');
        }
    });
});



document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('examForm');
    if (!form) return;

    form.addEventListener('submit', async function (e) {
        e.preventDefault();

        const selected = document.querySelector('input[name="exam_date_id"]:checked');
        if (!selected) {
            Swal.fire('Please select an exam date first.', '', 'warning');
            return;
        }

        const examDateId = selected.value;

        try {
            Swal.fire({
                title: 'Processing...',
                allowOutsideClick: false,
                didOpen: () => Swal.showLoading(),
            });

            const response = await fetch(form.dataset.registerUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': form.dataset.csrf
                },
                body: JSON.stringify({ exam_date_id: examDateId }),
            });

            const data = await response.json();
            Swal.close();

            // Handle responses
            switch (data.status) {
                case 'same':
                    Swal.fire({
                        icon: 'info',
                        title: 'Already Registered!',
                        html: data.message,
                    });
                    break;

                case 'blocked':
                    Swal.fire({
                        icon: 'warning',
                        title: 'Exam Already Scheduled',
                        html: data.message,
                    });
                    break;

                case 'confirm':
                    Swal.fire({
                        title: 'Already Registered!',
                        html: `You are already registered for this exam on <b>${data.current_date}</b> (${data.current_time}).<br><br>Do you want to change your exam date?`,
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonText: 'Yes, change it',
                        cancelButtonText: 'No, keep existing',
                        confirmButtonColor: '#4f46e5',
                    }).then(async (result) => {
                        if (result.isConfirmed) {
                            Swal.fire({
                                title: 'Updating...',
                                text: 'Please wait while we update your exam date.',
                                allowOutsideClick: false,
                                didOpen: () => Swal.showLoading(),
                            });

                            const updateRes = await fetch(form.dataset.registerUrl, {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'Accept': 'application/json',
                                    'X-CSRF-TOKEN': form.dataset.csrf
                                },
                                body: JSON.stringify({
                                    exam_date_id: examDateId,
                                    confirm_change: true
                                }),
                            });

                            const updateData = await updateRes.json();
                            Swal.close();

                            if (updateData.status === 'success') {
                                Swal.fire('Updated!', 'Your exam date has been changed successfully.', 'success')
                                    .then(() => location.reload());
                            } else {
                                Swal.fire('Error', updateData.message || 'Something went wrong.', 'error');
                            }
                        }
                    });
                    break;

                case 'success':
                    Swal.fire('Success!', data.message || 'You have registered successfully.', 'success')
                        .then(() => location.reload());
                    break;

                default:
                    Swal.fire('Error', data.message || 'Something went wrong.', 'error');
                    break;
            }
        } catch (error) {
            Swal.close();
            Swal.fire('Error', 'Unable to connect to server.', 'error');
        }
    });
});


document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.view-details').forEach(button => {
        button.addEventListener('click', function () {
            const course = this.dataset.course;
            const date = this.dataset.date;
            const time = this.dataset.time;
            const status = this.dataset.status;
            const registered = this.dataset.registered;
            const mode = this.dataset.mode || 'Online';
            const center = this.dataset.center || 'N/A';
            const remaining = this.dataset.remaining || '—';

            Swal.fire({
                title: `<span class="text-xl font-semibold text-gray-800">${course}</span>`,
                html: `
                    <div class="text-left text-gray-700 mt-3 leading-relaxed">
                        <p><strong>📅 Exam Date:</strong> ${date}</p>
                        <p><strong>⏰ Time:</strong> ${time}</p>
                        <p><strong>🏛 Mode:</strong> ${mode}</p>
                        <p><strong>📍 Exam Center:</strong> ${center}</p>
                        <p><strong>🎟 Remaining Seats:</strong> ${remaining}</p>
                        <p><strong>🗓 Registered On:</strong> ${registered}</p>
                        <p><strong>📘 Status:</strong> <span class="text-green-600">${status}</span></p>
                        <hr class="my-3">
                        <p class="text-sm text-gray-500">If you need to change your exam slot, please visit the course page.</p>
                    </div>
                `,
                confirmButtonText: 'Close',
                confirmButtonColor: '#4f46e5',
                width: 520,
                background: '#fff',
                showClass: { popup: 'animate__animated animate__fadeInDown' },
                hideClass: { popup: 'animate__animated animate__fadeOutUp' }
            });
        });
    });
});


