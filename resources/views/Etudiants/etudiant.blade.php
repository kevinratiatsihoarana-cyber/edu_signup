 @extends('admin.admin_dashboard')
@section('admin')
 <div class="content-body">
            <!-- row -->
            <div class="container-fluid">
				    
				<div class="row page-titles mx-0">
                    <div class="col-sm-6 p-md-0">
                        <div class="welcome-text">
                            <h4>Tous les etudiants</h4>
                        </div>
                    </div>
                    <div class="col-sm-6 p-md-0 justify-content-sm-end mt-2 mt-sm-0 d-flex">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="index.html">Home</a></li>
                            <li class="breadcrumb-item active"><a href="javascript:void(0);">etudiant</a></li>
                            <li class="breadcrumb-item active"><a href="javascript:void(0);">tous les etudiants</a></li>
                        </ol>
                    </div>
                </div>
				
				<div class="row">
					<div class="col-lg-12">
						<div class="row tab-content">
							<div id="list-view" class="tab-pane fade active show col-lg-12">
								<div class="card">
									<div class="card-header">
										<h4 class="card-title">Tous les liste d'etudiant  </h4>
										<a href="{{url('Etudiants/ajouter_etudiant')}}" class="btn btn-primary">+ Ajouter</a>
									</div>
									<div class="card-body">
										<div class="table-responsive">
											<table id="example3" class="display" style="min-width: 845px">
												<thead>
													<tr>
														<th>Nom</th>
														<th>Prenom</th>
														<th>Date de naissance</th>
														<th>Numero</th>
														<th>Numero matricule</th>
														<th>Action</th>
													</tr>
												</thead>
												<tbody>
													@foreach($etudiants as $single)
													<tr>
														<td>{{$single->nom}}</td>
														<td>{{$single->prenom}}</td>
														<td>{{$single->date_naissance}}</td>
														<td>{{$single->numero}}</td>
														<td>{{$single->numero_matricule}}</td>
														
														<td>
															<a href="{{url('/Etudiants/edit_etudiant/'.$single->id)}}" class="btn btn-sm btn-primary"><i class="la la-pencil"></i></a>
															<a href="{{url('/Etudiants/delete_etudiant/'.$single->id)}}" class="btn btn-sm btn-danger" onclick="return confirm('Est tu sure de vouloir supprimer?')"><i class="la la-trash-o"></i></a>
														</td>												
													</tr>
													@endforeach
											
													
											
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			   
            </div>
        </div>

@endsection