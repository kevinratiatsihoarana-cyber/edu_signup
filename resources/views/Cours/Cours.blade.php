@extends('admin.admin_dashboard')
@section('admin')
 <div class="content-body">
            <!-- row -->
            <div class="container-fluid">
				    
				<div class="row page-titles mx-0">
                    <div class="col-sm-6 p-md-0">
                        <div class="welcome-text">
                            <h4>Tous les cours</h4>
                        </div>
                    </div>
                    <div class="col-sm-6 p-md-0 justify-content-sm-end mt-2 mt-sm-0 d-flex">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="index.html">Home</a></li>
                            <li class="breadcrumb-item active"><a href="javascript:void(0);">cours</a></li>
                            <li class="breadcrumb-item active"><a href="javascript:void(0);">tous les cours</a></li>
                        </ol>
                    </div>
                </div>
				
				<div class="row">
					<div class="col-lg-12">
						<div class="row tab-content">
							<div id="list-view" class="tab-pane fade active show col-lg-12">
								<div class="card">
									<div class="card-header">
										<h4 class="card-title">Tous les cours  </h4>
										<a href="{{url('Cours/ajouter_cours')}}" class="btn btn-primary">+ Ajouter</a>
									</div>
									<div class="card-body">
										<div class="table-responsive">
											<table id="example3" class="display" style="min-width: 845px">
												<thead>
													<tr>
														<th>Matière</th>
                                                        <th>Debut du cours</th>
														<th>Durer</th>
														<th>Professeur</th>
														<th>Nombre d'etudiant</th>
														<th>Action</th>
													</tr>
												</thead>
												<tbody>
													@foreach($cours as $single)
													<tr>
														<td><a href="{{url('/Cours/voir_cours/'.$single->id)}}">{{$single->matiere}}</a></td>
														<td>{{$single->debut_cours}}</td>
														<td>{{$single->durer_cours}}</td>
														<td>{{$single->professeur}}</td>
														<td>{{$single->nombre_etudiant}}</td>
														
														<td>
															<a href="{{url('/Cours/edit_cours/'.$single->id)}}" class="btn btn-sm btn-primary"><i class="la la-pencil"></i></a>
															<a href="{{url('/Cours/delete_cours/'.$single->id)}}" class="btn btn-sm btn-danger" onclick="return confirm('Est tu sure de vouloir supprimer?')"><i class="la la-trash-o"></i></a>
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