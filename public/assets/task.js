

var table = $('#example').DataTable({

    ajax: '/api/tasks',
    columns: [
        {
            data: null,
            render: function (data, type, row, meta) {
                return meta.row + 1;
            },
        },
        { data: 'user_name' },
        { data: 'project' },
        { data: 'task' },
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
        { data: 'user_date' },

        {
            data: null, // use null for action column
            render: function (data, type, row) {
                return `
                    <button class="btn btn-sm btn-primary edit-btn" data-id="${row.id}">Edit</button>
                    <button class="btn btn-sm btn-danger delete-btn" data-id="${row.id}">Delete</button>
                `;
            },
            orderable: false,
            searchable: false
        }
    ]
});

function form_reset() {
    $('#projectForm')[0].reset();
    $('#edit_id').val('');
    $('.title').text('Create');

}

$(document).ready(function () {

    $('#example').on('click', '.edit-btn', function () {
        var table = $('#example').DataTable();
        var rowData = table.row($(this).parents('tr')).data();
        console.log(rowData);
        $('#edit_id').val(rowData.id);
        $('#project_id').val(rowData.project_id);
        $('#user_id').val(rowData.user_id);

        $('#task').val(rowData.task);
        $('#due_dates').val(rowData.format_due_date);
        // $('#Project').val(rowData.project);

        $('#CreateandUpdate').modal('show');
        $('.title').text('Update');
    });

    $('#example').on('click', '.delete-btn', function () {
        var rowData = table.row($(this).parents('tr')).data();
        $('#delete_id').val(rowData.id);
        $('#DeleteModal').modal('show');
    });
});

$('#projectForm').on('submit', function (e) {
    e.preventDefault();
    e.stopPropagation();

    $.ajax({
        url: "/api/tasks",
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


$('#DeleteForm').on('submit', function (e) {
    e.preventDefault();
    e.stopPropagation();

    var delete_id = $('#delete_id').val();

    $.ajax({
        url: "/api/tasks/" + delete_id,
        type: "Delete",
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
                $('#DeleteModal').modal('hide');
            } else {
                $.toast({
                    heading: 'Error',
                    text: response.message,
                    position: 'top-right',
                    icon: 'error',
                });
            }
        },
        error: function (xhr) {
            console.log(response);
        }
    });

    return false;
});

// $('#example').on('click', '.delete-btn', function () {
//     let id = $(this).data('id');

//     if (confirm('Are you sure you want to delete this project?')) {
//         $.ajax({
//             url: `/projects/${id}`,
//             type: 'DELETE', // or POST with _method: DELETE
//             success: function (res) {
//                 alert(res.message);
//                 $('#example').DataTable().ajax.reload();

//             },
//             error: function (err) {
//                 alert('Error deleting project!');
//             }
//         });
//     }
// });
