import './bootstrap';


console.log('delete');
import Swal from 'sweetalert2';
window.Swal = Swal;

$(document).ready(function() {
    console.log('ready');
    $('.confirmed-delete').on('click', function(e) {
    const name = $(this).data('name') || 'this item';
    e.preventDefault();
    const form = $(this).closest('form');
    Swal.fire({
        title: 'Bạn có chắc chắn muốn xóa ' + name + ' ?',
        text: "Hành động này không thể hoàn tác!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Xác nhận',
        cancelButtonText: 'Hủy'
    }).then((result) => {
        if (result.isConfirmed) {
            form.submit();
        }
    });
});
});

