@extends('admin.admin_dashboard')
@section('admin')
    <div class="content-body">
            <!-- row -->
            <div class="container-fluid">
			
                <div class="row page-titles mx-0">
                    <div class="col-sm-6 p-md-0">
                        <div class="welcome-text">
                            <h4>Mon Profile</h4>
                        </div>
                    </div>
                    <div class="col-sm-6 p-md-0 justify-content-sm-end mt-2 mt-sm-0 d-flex">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="index.html">Home</a></li>
                            <li class="breadcrumb-item active"><a href="javascript:void(0);">Profile</a></li>
                        </ol>
                    </div>
                </div>
				
				<div class="row">
					<div class="col-xl-3 col-xxl-4 col-lg-4">
						<div class="row">
							<div class="col-lg-12">
								<div class="card">
									<div class="text-center p-3 overlay-box" style="background-image: url(images/big/img1.jpg);">
										<div class="profile-photo">
											<img src="{{asset('upload/admin_images/20241119060téléchargement.png')}}" width="100" class="img-fluid rounded-circle" alt="">
										</div>
										<h3 class="mt-3 mb-1 text-white">Deangelo Sena</h3>
										<p class="text-white mb-0">Senior Manager</p>
									</div>
									<ul class="list-group list-group-flush">
										<li class="list-group-item d-flex justify-content-between"><span class="mb-0">Nom</span> <strong class="text-muted">1204	</strong></li>
										<li class="list-group-item d-flex justify-content-between"><span class="mb-0">prenom</span> <strong class="text-muted">2540	</strong></li>
										<li class="list-group-item d-flex justify-content-between"><span class="mb-0">Email</span> <strong class="text-muted">2540</strong></li>
									</ul>
									
								</div>
							</div>
							
						
						
						</div>
					</div>
					<div class="col-xl-9 col-xxl-8 col-lg-8">
						<div class="card">
                            <div class="card-body">
                                           
									     <div class="form-group row">
                                            <label class="col-sm-2 col-form-label">Nom</label>
                                            <div class="col-sm-10">
                                                <input type="email" class="form-control" placeholder="nom">
                                            </div>
                                         </div>
                                         <div class="form-group row">
                                            <label class="col-sm-2 col-form-label">Email</label>
                                            <div class="col-sm-10">
                                                <input type="email" class="form-control" placeholder="email">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                        <label class="col-sm-2 col-form-label">photo</label>
                                        <div class="col-sm-10">
                                        <div class="custom-file" >
                                                <input type="file" class="custom-file-input">
                                                <label class="custom-file-label">choisir un photo</label>
                                        </div>
                                        </div>
                                        </div>
                                        
                                            <hr>
                                        
                                        <div class="col-lg-12 col-md-12 col-sm-12">
											<button  name='submit' value='submit' type="submit" class="btn btn-primary">Valider</button>
											<a  href="" class="btn btn-light">retour</a>
										</div>

                              </div>
                                        
                                 
                                </div>
                           
						</div>
					</div>
				</div>
				
            </div>
        </div>
@endsection