

var table = $('#example').DataTable({

    ajax: '/api/user_tasks_list',
    columns: [
        {
            data: null,
            render: function (data, type, row, meta) {
                return meta.row + 1;
            },
        },
        { data: 'project' },
        { data: 'task' },
        // { data: 'status' },
        {
            data: null, // use null for action column
            render: function (data, type, row) {
                var color = '';
                if (row.status == 'In Progress') {
                    color = 'background: #ffc107';
                } else if (row.status == 'Done') {
                    color = 'background: #008009';
                } else {
                    color = 'background: #D93025';

                }

                return `
                    <span class="status_design" style="${color}">${row.status}</span>
                `;
            },
        },
        { data: 'due_date' },
        {
            data: null, // use null for action column
            render: function (data, type, row) {
                return `
                    <button class="btn btn-sm btn-primary edit-btn" data-id="${row.id}">Edit</button>
                `;
            },
            orderable: false,
            searchable: false
        }

    ]
});


$(document).ready(function () {

    $('#example').on('click', '.edit-btn', function () {
        var table = $('#example').DataTable();
        var rowData = table.row($(this).parents('tr')).data();
        $('#edit_id').val(rowData.id);
        $('#project').val(rowData.project);
        $('#task').val(rowData.task);
        $('#due_dates').val(rowData.format_due_date);
        $('#status').val(rowData.status);
        $('#CreateandUpdate').modal('show');
        $('.title').text('Update');
    });
});

$('#projectForm').on('submit', function (e) {
    e.preventDefault();
    e.stopPropagation();

    $.ajax({
        url: "/api/user_tasks",
        type: "POST",
        data: $(this).serialize(),
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        success: function (response) {

            if (response.code == 200) {
                $.toast({
                    heading: 'Success',
                    text: response.message,
                    position: 'top-right',
                    icon: 'success',
                });
                table.ajax.reload();
                $('#CreateandUpdate').modal('hide');
            } else {
                $.toast({
                    heading: 'Error',
                    text: response.message,
                    position: 'top-right',
                    icon: 'error',
                });
            }
            console.log(response);
        },
        error: function (xhr) {
            console.log(response);
        }
    });

    return false;
});


