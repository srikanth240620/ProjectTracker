

var table = $('#example').DataTable({

    ajax: '/api/projects',
    columns: [
        {
            data: null,
            render: function (data, type, row, meta) {
                return meta.row + 1;
            },
        },
        { data: 'project' },
        { data: 'date' },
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
        $('#edit_id').val(rowData.id);
        $('#Project').val(rowData.project);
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
        url: "/api/projects",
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
        url: "/api/projects/" + delete_id,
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
