@extends('layouts.app')

@section('style')
<link rel="stylesheet" href="https://cdn.datatables.net/2.3.4/css/dataTables.dataTables.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/jquery-toast-plugin/dist/jquery.toast.min.css">

<style>
     #example {
        text-align: left; /* aligns all text in the table */
    }
    #example th,
    #example td {
        text-align: left;
    }
</style>

@endsection

@section('content')
<div class="container">
    <div class="row justify-content-center">
         <div class="col-md-12 mb-4 text-center">
          <h4>Project Details</h4>
        </div>
        <div class="col-md-12 text-end mb-4 ">
           <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" onclick="form_reset()" data-bs-target="#CreateandUpdate">
  Add
</button>


        </div>
<div class="col-md-12">
    <table id="example" class="display" style="width:100%">
    <thead>
        <tr>
            <th>ID</th>
            <th>Project</th>
            <th>Date</th>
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
        <h5 class="modal-title" id="CreateandUpdateLabel">Project <span class="title"></span></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="projectForm">
      <div class="modal-body">
        
            <div class="row">
                <div class="col-md-12">
    {{-- <label for="Project" class="form-label">Project Name</label> --}}
    <input type="text" class="form-control" name="project" id="Project" placeholder="Project Name">
                </div>
            </div>
       
      </div>
      <div class="modal-footer">
        <input type="hidden" name="edit_id" id="edit_id">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-success"><span class="title"></span></button>
      </div>
       </form>
    </div>
  </div>
</div>

<!-- Modal -->
<div class="modal fade" id="DeleteModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Project Delete</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="DeleteForm">
      <div class="modal-body">
            <div>Are you sure you want to delete this project?</div>
      </div>
      <div class="modal-footer">
        <input type="hidden" name="edit_id" id="delete_id">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-danger">Delete</button>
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

<script src="{{url('/assets/project.js')}}">



</script>

@endsection
