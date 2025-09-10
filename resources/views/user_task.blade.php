@extends('layouts.app')

@section('style')
<link rel="stylesheet" href="https://cdn.datatables.net/2.3.4/css/dataTables.dataTables.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/jquery-toast-plugin/dist/jquery.toast.min.css">

<style>
     #example {
        text-align: left;
    }
    #example th,
    #example td {
        text-align: left;
    }
    .status_design{
     padding: 6px 10px;
    font-size: 13px;
    border-radius: 100px;
    color: white;
    font-weight: 500;
    }
</style>

@endsection

@section('content')
<div class="container">
    <div class="row justify-content-center">

      <div class="col-md-12 mb-4 text-center">
          <h4>Task Details</h4>
        </div>
       
<div class="col-md-12">
    <table id="example" class="display" style="width:100%">
    <thead>
        <tr>
            <th>ID</th>
            <th>Project</th>
            <th>Task</th>
            <th>Status</th>
            <th>Due Date</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody></tbody>
</table>
</div>



    </div>
</div>




<!-- Modal -->
<div class="modal fade" id="CreateandUpdate" tabindex="-1" aria-labelledby="CreateandUpdateLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="CreateandUpdateLabel">Task <span class="title"></span></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="projectForm">
      <div class="modal-body">
        
            <div class="row">

                <div class="col-md-12 mt-2">
                <label class="form-label">Project</label>
    <input type="text" class="form-control" name="task" readonly id="project">
                </div>


                <div class="col-md-12 mt-2">
                <label class="form-label">Task</label>
    <input type="text" class="form-control" readonly name="task" id="task">
                </div>

                 <div class="col-md-12 mt-2">
                <label class="form-label">Due Dates</label>
    <input type="date" class="form-control" min="{{date('Y-m-d')}}" readonly name="due_date" id="due_dates">
                </div>
            </div>

             <div class="col-md-12 mt-2">
                <label class="form-label">Status</label>
   <select name="status" required id="status" class="form-control">
    <option value="">--Select--</option>
    <option value="To Do">To Do</option>
    <option value="In Progress">In Progress</option>
    <option value="Done">Done</option>
   </select>
               
            </div>
       
      </div>
      <div class="modal-footer">
        <input type="hidden" name="edit_id" id="edit_id">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary"><span class="title"></span></button>
      </div>
       </form>
    </div>
  </div>
</div>




@endsection

@section('script')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/2.3.4/js/dataTables.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jquery-toast-plugin/dist/jquery.toast.min.js"></script>

<script src="{{url('/assets/user_task.js')}}">



</script>

@endsection
