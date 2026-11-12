<!-- Scroll to Top Button-->
<a class="scroll-to-top rounded" href="#page-top">
    <i class="fas fa-angle-up"></i>
</a>

<!-- Logout Modal (SB Admin 2 Standard) -->
<div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="logoutModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="logoutModalLabel">Xác nhận đăng xuất?</h5>
                <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">Chọn "Đăng xuất" bên dưới nếu bạn muốn kết thúc phiên làm việc quản trị hiện tại.</div>
            <div class="modal-footer">
                <button class="btn btn-secondary" type="button" data-dismiss="modal">Hủy</button>
                <a class="btn btn-primary" href="{{ route('admin.auth.logout') }}">Đăng xuất</a>
            </div>
        </div>
    </div>
</div>

<!-- Global Delete Confirmation Modal (Hộp thoại xác nhận trước thao tác xóa quan trọng) -->
<div class="modal fade" id="confirmDeleteModal" tabindex="-1" role="dialog" aria-labelledby="confirmDeleteModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="confirmDeleteModalLabel">
                    <i class="fas fa-exclamation-triangle mr-2"></i>Xác nhận xóa dữ liệu
                </h5>
                <button class="close text-white" type="button" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">
                <p class="mb-1" id="confirmDeleteMessage">Bạn có chắc chắn muốn xóa bản ghi này không?</p>
                <small class="text-muted">Hệ thống sẽ kiểm tra ràng buộc dữ liệu lịch sử trước khi thực hiện thao tác.</small>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" type="button" data-dismiss="modal">Hủy bỏ</button>
                <form id="confirmDeleteForm" method="POST" action="">
                    @csrf
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-trash mr-1"></i> Xác nhận xóa
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap core JavaScript-->
<script src="{{ asset('sb-admin-2/vendor/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('sb-admin-2/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

<!-- Core plugin JavaScript-->
<script src="{{ asset('sb-admin-2/vendor/jquery-easing/jquery.easing.min.js') }}"></script>

<!-- Custom scripts for all pages-->
<script src="{{ asset('sb-admin-2/js/sb-admin-2.min.js') }}"></script>

<!-- Page level plugins -->
<script src="{{ asset('sb-admin-2/vendor/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('sb-admin-2/vendor/datatables/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('sb-admin-2/vendor/chart.js/Chart.min.js') }}"></script>

<script>
    $(document).ready(function () {
        $(document).on('click', '.btn-delete-confirm', function (e) {
            e.preventDefault();
            var url = $(this).data('url');
            var name = $(this).data('name') || 'bản ghi này';
            var msgEl = $('#confirmDeleteMessage').empty();
            msgEl.append(document.createTextNode('Bạn có chắc chắn muốn xóa '));
            msgEl.append($('<strong>').text(name));
            msgEl.append(document.createTextNode(' không?'));
            $('#confirmDeleteForm').attr('action', url);
            $('#confirmDeleteModal').modal('show');
        });
    });
</script>
