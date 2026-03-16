<footer class="bg-dark text-white mt-5 py-4">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6 text-center text-md-start">
                <p class="mb-0"><i class="fas fa-copyright me-1"></i><?php echo date('Y'); ?> प्रतिलिपि अधिकार नेपाली सेना | IT Assets Management System</p>
            </div>
            <div class="col-md-6 text-center text-md-end">
                <p class="mb-0"><i class="fas fa-code me-1"></i>Developed By : श्री साइबर सुरक्षा निर्देशनालय, नेपाली सेना</p>
            </div>
        </div>
    </div>
</footer>

<script>
$(document).ready(function() {
    // DataTable initialization - allow override via data attribute
    $('table.datatable').each(function() {
        var table = $(this);
        var pageLength = table.data('page-length') || 10;
        var lengthMenu = table.data('length-menu') ? JSON.parse(table.data('length-menu')) : [10, 25, 50, 100];
        
        table.DataTable({
            searching: true,
            ordering: true,
            paging: true,
            info: true,
            pageLength: pageLength,
            lengthMenu: lengthMenu,
            language: {
                search: "Search:",
                lengthMenu: "Show _MENU_ entries",
                info: "Showing _START_ to _END_ of _TOTAL_ entries",
                infoEmpty: "Showing 0 to 0 of 0 entries",
                infoFiltered: "(filtered from _MAX_ total entries)",
                paginate: {
                    first: "First",
                    last: "Last",
                    next: "Next",
                    previous: "Previous"
                }
            }
        });
    });
    
    // Window Control Functions
    // Close button - removes the card from the page
    $('.window-dot.dot-red').on('click', function(e) {
        e.stopPropagation();
        $(this).closest('.table-card, .card, .table-responsive').fadeOut(300, function() {
            $(this).remove();
        });
    });
    
    // Minimize button - collapses the card body
    $('.window-dot.dot-yellow').on('click', function(e) {
        e.stopPropagation();
        var container = $(this).closest('.table-card, .card, .table-responsive');
        var target = container.find('.card-body, table');
        target.slideToggle(300);
    });
    
    // Maximize button - toggles fullscreen mode
    $('.window-dot.dot-green').on('click', function(e) {
        e.stopPropagation();
        var container = $(this).closest('.table-card, .card, .table-responsive');
        container.toggleClass('fullscreen-card fullscreen-table');
        
        if (container.hasClass('fullscreen-card') || container.hasClass('fullscreen-table')) {
            container.css({
                'position': 'fixed',
                'top': '0',
                'left': '0',
                'width': '100%',
                'height': '100%',
                'z-index': '9999',
                'overflow': 'auto',
                'background': 'white',
                'padding': '20px'
            });
        } else {
            container.css({
                'position': '',
                'top': '',
                'left': '',
                'width': '',
                'height': '',
                'z-index': '',
                'overflow': '',
                'background': '',
                'padding': ''
            });
        }
    });
});
</script>
</body>
</html>
