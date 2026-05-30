   @extends('admin.admin_dashboard')
@section('admin')
  <div class="content-body">
            <!-- row -->
            <div class="container-fluid">
				    
                <div class="row page-titles mx-0">
                    <div class="col-sm-6 p-md-0">
                        <div class="welcome-text">
                            <h4>Modifier Cours</h4>
                        </div>
                    </div>
                    <div class="col-sm-6 p-md-0 justify-content-sm-end mt-2 mt-sm-0 d-flex">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="index.html">Home</a></li>
                            <li class="breadcrumb-item active"><a href="add-professor.html">Cours</a></li>
                            <li class="breadcrumb-item active"><a href="javascript:void(0)">Modifier Cours</a></li>
                        </ol>
                    </div>
                </div>
				
				<div class="row">
					<div class="col-xl-12 col-xxl-12 col-sm-12">
                        <div class="card">
							<div class="card-body">
                                <form action="#" method="post" enctype="multipart/form-data">
									@csrf
									<div class="row">
										<div class="col-lg-6 col-md-6 col-sm-12">
											<div class="form-group">
												<label class="form-label">Matière</label>
												<input type="text" name="matiere" value="{{$cours_details->matiere}}" class="form-control">
											</div>
										</div>
										<div class="col-lg-6 col-md-6 col-sm-12">
											<div class="form-group">
												<label class="form-label">Professeur</label>
												<input type="text" name="professeur" value="{{$cours_details->professeur}}" class="form-control">
											</div>
										</div>
										<div class="col-lg-6 col-md-6 col-sm-12">
											<div class="form-group">
												<label class="form-label">Debut du cours</label>
												<input type="date" name="debut_cours" value="{{$cours_details->debut_cours}}" class="form-control">
											</div>
										</div>
										<div class="col-lg-6 col-md-6 col-sm-12">
											<div class="form-group">
												<label class="form-label">Durer du cours</label>
												<input type="text" name="durer_cours" value="{{$cours_details->durer_cours}}" class="form-control">
											</div>
										</div>
										<div class="col-lg-6 col-md-6 col-sm-12">
											<div class="form-group">
												<label class="form-label">nombre d'etudiant</label>
												<input type='text'  name="nombre_etudiant" value="{{$cours_details->nombre_etudiant}}" class="form-control" >
											</div>
										</div>
										<div class="col-lg-6 col-md-6 col-sm-12">
											<div class="form-group fallback w-100">
												<label class="form-label d-block">Photo</label>
												<input type="file" name='image'  class="dropify" data-default-file="" id="Image">
											</div>
											 <div class="mb-3">
                                       <img id='showImage' width="60" src="#" alt="photo">
				                        </div>
										</div>
										
										<div class="col-lg-12 col-md-12 col-sm-12">
											<button  name='submit' value='submit' type="submit" class="btn btn-primary">Valider</button>
											<a  href="{{url('Cours/Cour')}}" class="btn btn-light">retour</a>
										</div>
									</div>
								</form>
                            </div>
                        </div>
                    </div>
				</div>
            </div>
        </div>
        @endsection