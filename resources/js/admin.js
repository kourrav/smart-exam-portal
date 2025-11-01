// resources/js/admin.js
import $ from 'jquery';
import 'select2';
import axios from 'axios';
import Swal from 'sweetalert2';

// Ensure jQuery is available globally if some plugins expect it
window.$ = window.jQuery = $;
window.axios = axios;
window.Swal = Swal;

// CSRF header for Axios
const tokenMeta = document.querySelector('meta[name="csrf-token"]');
if (tokenMeta) {
    axios.defaults.headers.common['X-CSRF-TOKEN'] = tokenMeta.getAttribute('content');
}

// Document ready
$(function() {
     // ✅ Setup global AJAX CSRF token header
     $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });
    // --- Select2 default init for any select with data-placeholder or specific ids ---
    if ($.fn.select2) {
        $('#student_select').select2({
            placeholder: 'Search students...',
            width: '100%'
        });

        $('#courses_select').select2({
            placeholder: $('#courses_select').data('placeholder') || 'Select courses',
            width: '100%'
        });

        $('#courses').select2({
            placeholder: 'Select courses to assign',
            width: '100%'
        });

        $('#student_select').on('change', function() {
            const studentId = $(this).val();
            if (studentId) {
                // we will build edit url from data-edit-route-base or fallback
                const base = $(this).data('edit-route-base') || null;
                if (base) {
                    // base contains something like route('admin.assignments.edit', '__id__')
                    // replace placeholder __id__ if present
                    const url = base.replace('__id__', studentId);
                    window.location.href = url;
                } else {
                    // fallback: try redirect to a URL pattern /admin/assignments/{id}/edit
                    window.location.href = `/admin/assignments/${studentId}/edit`;
                }
            }
        });
    }

     // ✅ Attach event listener for delete buttons
     $(document).on('click', '.confirm-user-delete', function (e) {
        e.preventDefault();
        const url = $(this).data('url'); // get the URL from button data-url
        Swal.fire({
            title: 'Are you sure? You want to delete this user?',
            text: "This action cannot be undone!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!',
            customClass: {
                popup: 'rounded-2xl shadow-xl',
                confirmButton: 'px-5 py-2 rounded-lg text-white bg-red-600 hover:bg-red-700 font-semibold',
                cancelButton: 'px-5 py-2 rounded-lg bg-gray-200 text-gray-700 hover:bg-gray-300 font-semibold',
            }
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: url,
                    success: function (response) {
                        Swal.fire({
                            title: 'Deleted!',
                            text: 'User deleted successfully.',
                            icon: 'success',
                            timer: 1500,
                            showConfirmButton: false
                        }).then(() => {
                            location.reload();
                        });
                    },
                    error: function (xhr) {
                        Swal.fire({
                            title: 'Error!',
                            text: 'Something went wrong. Please try again.',
                            icon: 'error',
                        });
                    }
                });
            }
        });
    });
    // --- Course toggle buttons (AJAX) ---
    $(document).on('click', '.course-toggle-btn', function(e) {
        e.preventDefault();
        const $btn = $(this);
        const url = $btn.data('url');

        const currentLabel = $btn.text().trim();
        const asking = currentLabel === 'Disable' ? 'Disable this course?' : 'Enable this course?';

        Swal.fire({
            title: asking,
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Yes'
        }).then(function(res) {
            if (!res.isConfirmed) return;
            axios.patch(url)
                .then(function(response) {
                    const data = response.data;
                    Swal.fire({
                        toast: true,
                        position: 'top-end',
                        showConfirmButton: false,
                        timer: 1300,
                        icon: 'success',
                        title: data.message || 'Updated'
                    });

                    // Update status badge and button label
                    const $row = $btn.closest('tr');
                    if ($row.length) {
                        const $statusCell = $row.find('.status-cell').first();
                        if (data.is_active) {
                            $statusCell.html('<span class="inline-flex items-center px-2 py-0.5 rounded text-sm font-medium bg-green-100 text-green-800">Active</span>');
                            $btn.text('Disable');
                        } else {
                            $statusCell.html('<span class="inline-flex items-center px-2 py-0.5 rounded text-sm font-medium bg-red-100 text-red-800">Disabled</span>');
                            $btn.text('Enable');
                        }
                    }
                })
                .catch(function(err) {
                    Swal.fire('Error', 'Could not update status', 'error');
                });
        });
    });

    // --- Delete course (confirm) using existing delete form .delete-course-form ---
    $(document).on('submit', '.delete-course-form', function(e) {
        e.preventDefault();
        const $form = $(this);
        Swal.fire({
            title: 'Delete course?',
            text: 'This will soft-delete the course.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Delete'
        }).then(function(res) {
            if (!res.isConfirmed) return;
            $form.off('submit'); // avoid recursion
            $form.submit();
        });
    });

    // --- Assignment detach via AJAX (buttons .detach-btn) ---
    $(document).on('click', '.detach-btn', function(e) {
        e.preventDefault();
        const $btn = $(this);
        const url = $btn.data('url');

        Swal.fire({
            title: 'Remove course?',
            text: 'This will unassign the course from the student.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, remove'
        }).then(function(result) {
            if (!result.isConfirmed) return;
            axios.delete(url)
                .then(function(response) {
                    Swal.fire('Removed', response.data.message || 'Course removed', 'success')
                        .then(() => {
                            // if the button resides in a card row container, remove it from DOM
                            $btn.closest('div.flex.items-center.justify-between').remove();
                            // reload to show synced state (optional)
                            window.location.reload();
                        });
                })
                .catch(function(err) {
                    Swal.fire('Error', 'Could not remove course', 'error');
                });
        });
    }); 
    
    // ✅ Attach event listener for delete buttons
    $(document).on('click', '.confirm-exam-toggle', function (e) {
        e.preventDefault();
        const url = $(this).data('url'); // get the URL from button data-url

        Swal.fire({
            title: 'Are you sure?',
            text: "This action cannot be undone!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, update status!',
            customClass: {
                popup: 'rounded-2xl shadow-xl',
                confirmButton: 'px-5 py-2 rounded-lg text-white bg-red-600 hover:bg-red-700 font-semibold',
                cancelButton: 'px-5 py-2 rounded-lg bg-gray-200 text-gray-700 hover:bg-gray-300 font-semibold',
            }
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: url,
                    type: 'POST',                    
                    success: function (response) {
                        Swal.fire({
                            title: 'Toggle Status!',
                            text: 'Exam status updated.',
                            icon: 'success',
                            timer: 1500,
                            showConfirmButton: false
                        }).then(() => {
                            location.reload();
                        });
                    },
                    error: function (xhr) {
                        Swal.fire({
                            title: 'Error!',
                            text: 'Something went wrong. Please try again.',
                            icon: 'error',
                        });
                    }
                });
            }
        });
    });

    // ✅ Attach event listener for delete buttons
    $(document).on('click', '.confirm-exam-delete', function (e) {
        e.preventDefault();
        const url = $(this).data('url'); // get the URL from button data-url
        Swal.fire({
            title: 'Are you sure? You want to delete this exam date?',
            text: "This action cannot be undone!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!',
            customClass: {
                popup: 'rounded-2xl shadow-xl',
                confirmButton: 'px-5 py-2 rounded-lg text-white bg-red-600 hover:bg-red-700 font-semibold',
                cancelButton: 'px-5 py-2 rounded-lg bg-gray-200 text-gray-700 hover:bg-gray-300 font-semibold',
            }
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: url,
                    type: 'POST',                    
                    success: function (response) {
                        Swal.fire({
                            title: 'Deleted!',
                            text: 'Exam date deleted successfully.',
                            icon: 'success',
                            timer: 1500,
                            showConfirmButton: false
                        }).then(() => {
                            location.reload();
                        });
                    },
                    error: function (xhr) {
                        Swal.fire({
                            title: 'Error!',
                            text: 'Something went wrong. Please try again.',
                            icon: 'error',
                        });
                    }
                });
            }
        });
    });

    $(document).on('click', '.confirm-assign-delete', function (e) {
        e.preventDefault();
        const url = $(this).data('url');
    
        Swal.fire({
            title: 'Are you sure?',
            text: "This action cannot be undone!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!',
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: url,
                    type: 'POST',
                    success: function (response) {
                        Swal.fire({
                            title: 'Deleted!',
                            text: response.message,
                            icon: 'success',
                            timer: 1500,
                            showConfirmButton: false
                        }).then(() => location.reload());
                    },
                    error: function (xhr) {
                        let msg = xhr.responseJSON?.message || 'Something went wrong';
                        Swal.fire({
                            title: 'Error!',
                            text: msg,
                            icon: 'error',
                        });
                    }
                });
            }
        });
    });

    

    // --- Assignment form submit (no special JS needed) ---
    // The assign form posts normally and will redirect with success

});
