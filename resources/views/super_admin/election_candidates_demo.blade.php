@extends('layouts/super_admin_layout')

@section('content')
<?php use \App\Http\Controllers\Controller;

?>
<!-- page content -->
<div id="app-content">
	<div class="app-content-area">
		<div class="container-fluid">
			<div class="row">
				<div class="col-lg-12 col-md-12 col-12">
					<!-- Page header -->
					<div class="mb-4">
						<h3 class="mb-0 ">#1 Election Candidates</h3> 
					</div>
				</div>
			</div>

			<!-- List -->
			<h5 class="mb-5"><i class="fa-duotone fa-chevron-right"></i> Branch Executive Committee 2024/2026</h5>
			<form id="submit-form">
				<input type="hidden" name="eid" value="1">
				<div class="row">
					<div class="col-12">
						<div class="card mb-6">
							<div class="card-body">
								<div class="d-flex justify-content-between align-items-center">
									<a class="text-dark fs-4 " data-bs-toggle="collapse" href="#1" aria-expanded="false" aria-controls="1"> 
										<i class="fa-duotone fa-chevron-down"></i>
										Chairman
										<span class="text-muted">(3)</span> 
									</a>
								</div>
								<div class="collapse" id="1">
									<div class="p-2 mt-4">
										<div class="row mb-2 border-bottom pb-2 g-0">
											<div class="col-lg-4 col-md-1 col-sm-1">
												<div class="d-flex">
													<div class="me-2">#1</div>
													<div class="form-check">
														<label>
															<input type="radio" name="chairman" value="SCN67543345"/> <span><strong>Vote</strong></span> 
														</label>
													</div>
												</div>
											</div>
											<div class="col-lg-4 col-md-4 col-sm-11">
												<div class="d-flex align-items-center">
													<a><img src="<?php echo url('assets/images/user-male-circle.png'); ?>" alt="Image" class="avatar avatar-sm rounded-circle avatar_img"></a>
													<div class="ms-2">
														<h5 class="mb-0">
															<a class="text-dark">Venatus Chukwuma Odo</a>
														</h5> 
													</div>
												</div>
											</div>
											<div class="col-lg-4 col-md-2 col-sm-12">
												<div class="d-flex justify-content-between"> 
													<span>SCN67543345</span>
												</div>
											</div>
										</div>

										<div class="row mb-2 border-bottom pb-2 g-0">
											<div class="col-lg-4 col-md-1 col-sm-1">
												<div class="d-flex">
													<div class="me-2">#2</div>
													<div class="form-check">
														<label>
															<input type="radio" name="chairman" value="SCN23456787" /> <span><strong>Vote</strong></span> 
														</label>
													</div>
												</div>
											</div>
											<div class="col-lg-4 col-md-4 col-sm-11">
												<div class="d-flex align-items-center">
													<a><img src="<?php echo url('assets/images/user-male-circle.png'); ?>" alt="Image" class="avatar avatar-sm rounded-circle avatar_img"></a>
													<div class="ms-2">
														<h5 class="mb-0">
															<a class="text-dark">Hypolite Bismark Ogboko</a>
														</h5> 
													</div>
												</div>
											</div>
											<div class="col-lg-4 col-md-2 col-sm-12">
												<div class="d-flex justify-content-between"> 
													<span>SCN23456787</span>
												</div>
											</div>
										</div>

										<div class="row mb-2 border-bottom pb-2 g-0">
											<div class="col-lg-4 col-md-1 col-sm-1">
												<div class="d-flex">
													<div class="me-2">#3</div>
													<div class="form-check">
														<label>
															<input type="radio" name="chairman" value="SCN65434678"/> <span><strong>Vote</strong></span> 
														</label>
													</div>
												</div>
											</div>
											<div class="col-lg-4 col-md-4 col-sm-11">
												<div class="d-flex align-items-center">
													<a><img src="<?php echo url('assets/images/user-male-circle.png'); ?>" alt="Image" class="avatar avatar-sm rounded-circle avatar_img"></a>
													<div class="ms-2">
														<h5 class="mb-0">
															<a class="text-dark">Joy Ugonwa Gbanigo</a>
														</h5> 
													</div>
												</div>
											</div>
											<div class="col-lg-4 col-md-2 col-sm-12">
												<div class="d-flex justify-content-between"> 
													<span>SCN65434678</span>
												</div>
											</div>
										</div>
									</div>
								</div>
								
							</div>
						</div>
					</div>
				</div>


				<div class="row">
					<div class="col-12">
						<div class="card mb-6">
							<div class="card-body">
								<div class="d-flex justify-content-between align-items-center">
									<a class="text-dark fs-4 " data-bs-toggle="collapse" href="#2" aria-expanded="false" aria-controls="2"> 
										<i class="fa-duotone fa-chevron-down"></i>
											Vice Chairman
										<span class="text-muted">(3)</span> 
									</a>
								</div>
								<div class="collapse" id="2">
									<div class="p-2 mt-4">
										<div class="row mb-2 border-bottom pb-2 g-0">
											<div class="col-lg-4 col-md-1 col-sm-1">
												<div class="d-flex">
													<div class="me-2">#1</div>
													<div class="form-check">
														<label>
															<input type="radio" name="vice_chairman" value="SCN29849387"/> <span><strong>Vote</strong></span> 
														</label>
													</div>
												</div>
											</div>
											<div class="col-lg-4 col-md-4 col-sm-11">
												<div class="d-flex align-items-center">
													<a><img src="<?php echo url('assets/images/user-male-circle.png'); ?>" alt="Image" class="avatar avatar-sm rounded-circle avatar_img"></a>
													<div class="ms-2">
														<h5 class="mb-0">
															<a class="text-dark">Nnamdi Benedict Aneke</a>
														</h5> 
													</div>
												</div>
											</div>
											<div class="col-lg-4 col-md-2 col-sm-12">
												<div class="d-flex justify-content-between"> 
													<span>SCN29849387</span>
												</div>
											</div>
										</div>

										<div class="row mb-2 border-bottom pb-2 g-0">
											<div class="col-lg-4 col-md-1 col-sm-1">
												<div class="d-flex">
													<div class="me-2">#2</div>
													<div class="form-check">
														<label>
															<input type="radio" name="vice_chairman" value="SCN98768465" /> <span><strong>Vote</strong></span> 
														</label>
													</div>
												</div>
											</div>
											<div class="col-lg-4 col-md-4 col-sm-11">
												<div class="d-flex align-items-center">
													<a><img src="<?php echo url('assets/images/user-male-circle.png'); ?>" alt="Image" class="avatar avatar-sm rounded-circle avatar_img"></a>
													<div class="ms-2">
														<h5 class="mb-0">
															<a class="text-dark">Augustine Obuna Onochiengwu</a>
														</h5> 
													</div>
												</div>
											</div>
											<div class="col-lg-4 col-md-2 col-sm-12">
												<div class="d-flex justify-content-between"> 
													<span>SCN98768465</span>
												</div>
											</div>
										</div>

										<div class="row mb-2 border-bottom pb-2 g-0">
											<div class="col-lg-4 col-md-1 col-sm-1">
												<div class="d-flex">
													<div class="me-2">#3</div>
													<div class="form-check">
														<label>
															<input type="radio" name="vice_chairman" value="SCN37657465"/> <span><strong>Vote</strong></span> 
														</label>
													</div>
												</div>
											</div>
											<div class="col-lg-4 col-md-4 col-sm-11">
												<div class="d-flex align-items-center">
													<a><img src="<?php echo url('assets/images/user-male-circle.png'); ?>" alt="Image" class="avatar avatar-sm rounded-circle avatar_img"></a>
													<div class="ms-2">
														<h5 class="mb-0">
															<a class="text-dark">Ebele Elizabeth Lorentia Aka</a>
														</h5> 
													</div>
												</div>
											</div>
											<div class="col-lg-4 col-md-2 col-sm-12">
												<div class="d-flex justify-content-between"> 
													<span>SCN37657465</span>
												</div>
											</div>
										</div>
									</div>
								</div>
								
							</div>
						</div>
					</div>
				</div>


				<div class="row">
					<div class="col-12">
						<div class="card mb-6">
							<div class="card-body">
								<div class="d-flex justify-content-between align-items-center">
									<a class="text-dark fs-4 " data-bs-toggle="collapse" href="#3" aria-expanded="false" aria-controls="3"> 
										<i class="fa-duotone fa-chevron-down"></i>
											Secretary
										<span class="text-muted">(2)</span> 
									</a>
								</div>
								<div class="collapse" id="3">
									<div class="p-2 mt-4">
										<div class="row mb-2 border-bottom pb-2 g-0">
											<div class="col-lg-4 col-md-1 col-sm-1">
												<div class="d-flex">
													<div class="me-2">#1</div>
													<div class="form-check">
														<label>
															<input type="radio" name="secretary" value="SCN16543276"/> <span><strong>Vote</strong></span> 
														</label>
													</div>
												</div>
											</div>
											<div class="col-lg-4 col-md-4 col-sm-11">
												<div class="d-flex align-items-center">
													<a><img src="<?php echo url('assets/images/user-male-circle.png'); ?>" alt="Image" class="avatar avatar-sm rounded-circle avatar_img"></a>
													<div class="ms-2">
														<h5 class="mb-0">
															<a class="text-dark">David Enyinnaya Ngwee</a>
														</h5> 
													</div>
												</div>
											</div>
											<div class="col-lg-4 col-md-2 col-sm-12">
												<div class="d-flex justify-content-between"> 
													<span>SCN16543276</span>
												</div>
											</div>
										</div>

										<div class="row mb-2 border-bottom pb-2 g-0">
											<div class="col-lg-4 col-md-1 col-sm-1">
												<div class="d-flex">
													<div class="me-2">#2</div>
													<div class="form-check">
														<label>
															<input type="radio" name="secretary" value="SCN76654374" /> <span><strong>Vote</strong></span> 
														</label>
													</div>
												</div>
											</div>
											<div class="col-lg-4 col-md-4 col-sm-11">
												<div class="d-flex align-items-center">
													<a><img src="<?php echo url('assets/images/user-male-circle.png'); ?>" alt="Image" class="avatar avatar-sm rounded-circle avatar_img"></a>
													<div class="ms-2">
														<h5 class="mb-0">
															<a class="text-dark">Emmanuel Chijindu Onuoha</a>
														</h5> 
													</div>
												</div>
											</div>
											<div class="col-lg-4 col-md-2 col-sm-12">
												<div class="d-flex justify-content-between"> 
													<span>SCN76654374</span>
												</div>
											</div>
										</div>

									</div>
								</div>
								
							</div>
						</div>
					</div>
				</div>

				<div class="row">
					<div class="col-12">
						<div class="card mb-6">
							<div class="card-body">
								<div class="d-flex justify-content-between align-items-center">
									<a class="text-dark fs-4 " data-bs-toggle="collapse" href="#4" aria-expanded="false" aria-controls="4"> 
										<i class="fa-duotone fa-chevron-down"></i>
											Assistant Secretary
										<span class="text-muted">(1)</span> 
									</a>
								</div>
								<div class="collapse" id="4">
									<div class="p-2 mt-4">
										<div class="row mb-2 border-bottom pb-2 g-0">
											<div class="col-lg-4 col-md-1 col-sm-1">
												<div class="d-flex">
													<div class="me-2">#1</div>
													<div class="form-check">
														<label>
															<input type="radio" name="assistant_secretary" value="SCN29088334"/> <span><strong>Vote</strong></span> 
														</label>
													</div>
												</div>
											</div>
											<div class="col-lg-4 col-md-4 col-sm-11">
												<div class="d-flex align-items-center">
													<a><img src="<?php echo url('assets/images/user-male-circle.png'); ?>" alt="Image" class="avatar avatar-sm rounded-circle avatar_img"></a>
													<div class="ms-2">
														<h5 class="mb-0">
															<a class="text-dark">Ihuoma Evangeline Erondu</a>
														</h5> 
													</div>
												</div>
											</div>
											<div class="col-lg-4 col-md-2 col-sm-12">
												<div class="d-flex justify-content-between"> 
													<span>SCN29088334</span>
												</div>
											</div>
										</div>

									

									</div>
								</div>
								
							</div>
						</div>
					</div>
				</div>


				<div class="row">
					<div class="col-12">
						<div class="card mb-6">
							<div class="card-body">
								<div class="d-flex justify-content-between align-items-center">
									<a class="text-dark fs-4 " data-bs-toggle="collapse" href="#5" aria-expanded="false" aria-controls="5"> 
										<i class="fa-duotone fa-chevron-down"></i>
											Treasurer
										<span class="text-muted">(2)</span> 
									</a>
								</div>
								<div class="collapse" id="5">
									<div class="p-2 mt-4">
										<div class="row mb-2 border-bottom pb-2 g-0">
											<div class="col-lg-4 col-md-1 col-sm-1">
												<div class="d-flex">
													<div class="me-2">#1</div>
													<div class="form-check">
														<label>
															<input type="radio" name="treasurer" value="SCN76398206"/> <span><strong>Vote</strong></span> 
														</label>
													</div>
												</div>
											</div>
											<div class="col-lg-4 col-md-4 col-sm-11">
												<div class="d-flex align-items-center">
													<a><img src="<?php echo url('assets/images/user-male-circle.png'); ?>" alt="Image" class="avatar avatar-sm rounded-circle avatar_img"></a>
													<div class="ms-2">
														<h5 class="mb-0">
															<a class="text-dark">Fidelis Ifeanyi Ejimnkonye</a>
														</h5> 
													</div>
												</div>
											</div>
											<div class="col-lg-4 col-md-2 col-sm-12">
												<div class="d-flex justify-content-between"> 
													<span>SCN76398206</span>
												</div>
											</div>
										</div>

										<div class="row mb-2 border-bottom pb-2 g-0">
											<div class="col-lg-4 col-md-1 col-sm-1">
												<div class="d-flex">
													<div class="me-2">#2</div>
													<div class="form-check">
														<label>
															<input type="radio" name="treasurer" value="SCN45970023" /> <span><strong>Vote</strong></span> 
														</label>
													</div>
												</div>
											</div>
											<div class="col-lg-4 col-md-4 col-sm-11">
												<div class="d-flex align-items-center">
													<a><img src="<?php echo url('assets/images/user-male-circle.png'); ?>" alt="Image" class="avatar avatar-sm rounded-circle avatar_img"></a>
													<div class="ms-2">
														<h5 class="mb-0">
															<a class="text-dark">Grace Ngozi Ngene-Ani</a>
														</h5> 
													</div>
												</div>
											</div>
											<div class="col-lg-4 col-md-2 col-sm-12">
												<div class="d-flex justify-content-between"> 
													<span>SCN45970023</span>
												</div>
											</div>
										</div>

									</div>
								</div>
								
							</div>
						</div>
					</div>
				</div>

				<div class="row">
					<div class="col-12">
						<div class="card mb-6">
							<div class="card-body">
								<div class="d-flex justify-content-between align-items-center">
									<a class="text-dark fs-4 " data-bs-toggle="collapse" href="#6" aria-expanded="false" aria-controls="6"> 
										<i class="fa-duotone fa-chevron-down"></i>
											Financial Secretary
										<span class="text-muted">(0)</span> 
									</a>
								</div>
								<div class="collapse" id="6">
									<div class="p-2 mt-4">
										

									</div>
								</div>
								
							</div>
						</div>
					</div>
				</div>

				<div class="row">
					<div class="col-12">
						<div class="card mb-6">
							<div class="card-body">
								<div class="d-flex justify-content-between align-items-center">
									<a class="text-dark fs-4 " data-bs-toggle="collapse" href="#7" aria-expanded="false" aria-controls="7"> 
										<i class="fa-duotone fa-chevron-down"></i>
											Social Secretary
										<span class="text-muted">(2)</span> 
									</a>
								</div>
								<div class="collapse" id="7">
									<div class="p-2 mt-4">
										<div class="row mb-2 border-bottom pb-2 g-0">
											<div class="col-lg-4 col-md-1 col-sm-1">
												<div class="d-flex">
													<div class="me-2">#1</div>
													<div class="form-check">
														<label>
															<input type="radio" name="social_secretary" value="SCN68973412"/> <span><strong>Vote</strong></span> 
														</label>
													</div>
												</div>
											</div>
											<div class="col-lg-4 col-md-4 col-sm-11">
												<div class="d-flex align-items-center">
													<a><img src="<?php echo url('assets/images/user-male-circle.png'); ?>" alt="Image" class="avatar avatar-sm rounded-circle avatar_img"></a>
													<div class="ms-2">
														<h5 class="mb-0">
															<a class="text-dark">Ukamaka Perpetual Ofoma</a>
														</h5> 
													</div>
												</div>
											</div>
											<div class="col-lg-4 col-md-2 col-sm-12">
												<div class="d-flex justify-content-between"> 
													<span>SCN68973412</span>
												</div>
											</div>
										</div>

										<div class="row mb-2 border-bottom pb-2 g-0">
											<div class="col-lg-4 col-md-1 col-sm-1">
												<div class="d-flex">
													<div class="me-2">#2</div>
													<div class="form-check">
														<label>
															<input type="radio" name="social_secretary" value="SCN88234710" /> <span><strong>Vote</strong></span> 
														</label>
													</div>
												</div>
											</div>
											<div class="col-lg-4 col-md-4 col-sm-11">
												<div class="d-flex align-items-center">
													<a><img src="<?php echo url('assets/images/user-male-circle.png'); ?>" alt="Image" class="avatar avatar-sm rounded-circle avatar_img"></a>
													<div class="ms-2">
														<h5 class="mb-0">
															<a class="text-dark">Joseph Uchechukwu Chibuoke</a>
														</h5> 
													</div>
												</div>
											</div>
											<div class="col-lg-4 col-md-2 col-sm-12">
												<div class="d-flex justify-content-between"> 
													<span>SCN88234710</span>
												</div>
											</div>
										</div>

									</div>
								</div>
								
							</div>
						</div>
					</div>
				</div>


				<div class="row">
					<div class="col-12">
						<div class="card mb-6">
							<div class="card-body">
								<div class="d-flex justify-content-between align-items-center">
									<a class="text-dark fs-4 " data-bs-toggle="collapse" href="#8" aria-expanded="false" aria-controls="8"> 
										<i class="fa-duotone fa-chevron-down"></i>
										Publicity Secretary
										<span class="text-muted">(1)</span> 
									</a>
								</div>
								<div class="collapse" id="8">
									<div class="p-2 mt-4">
										<div class="row mb-2 border-bottom pb-2 g-0">
											<div class="col-lg-4 col-md-1 col-sm-1">
												<div class="d-flex">
													<div class="me-2">#1</div>
													<div class="form-check">
														<label>
															<input type="radio" name="publicity_secretary" value="SCN34871276"/> <span><strong>Vote</strong></span> 
														</label>
													</div>
												</div>
											</div>
											<div class="col-lg-4 col-md-4 col-sm-11">
												<div class="d-flex align-items-center">
													<a><img src="<?php echo url('assets/images/user-male-circle.png'); ?>" alt="Image" class="avatar avatar-sm rounded-circle avatar_img"></a>
													<div class="ms-2">
														<h5 class="mb-0">
															<a class="text-dark">Daniel Chinedu Aneke</a>
														</h5> 
													</div>
												</div>
											</div>
											<div class="col-lg-4 col-md-2 col-sm-12">
												<div class="d-flex justify-content-between"> 
													<span>SCN34871276</span>
												</div>
											</div>
										</div>

									

									</div>
								</div>
								
							</div>
						</div>
					</div>
				</div>


				<div class="row">
					<div class="col-12">
						<div class="card mb-6">
							<div class="card-body">
								<div class="d-flex justify-content-between align-items-center">
									<a class="text-dark fs-4 " data-bs-toggle="collapse" href="#9" aria-expanded="false" aria-controls="9"> 
										<i class="fa-duotone fa-chevron-down"></i>
										Welfare Secretary
										<span class="text-muted">(1)</span> 
									</a>
								</div>
								<div class="collapse" id="9">
									<div class="p-2 mt-4">
										<div class="row mb-2 border-bottom pb-2 g-0">
											<div class="col-lg-4 col-md-1 col-sm-1">
												<div class="d-flex">
													<div class="me-2">#1</div>
													<div class="form-check">
														<label>
															<input type="radio" name="welfare_secretary" value="SCN55638273"/> <span><strong>Vote</strong></span> 
														</label>
													</div>
												</div>
											</div>
											<div class="col-lg-4 col-md-4 col-sm-11">
												<div class="d-flex align-items-center">
													<a><img src="<?php echo url('assets/images/user-male-circle.png'); ?>" alt="Image" class="avatar avatar-sm rounded-circle avatar_img"></a>
													<div class="ms-2">
														<h5 class="mb-0">
															<a class="text-dark">Chizube Ifeyinwa Nwajuaku</a>
														</h5> 
													</div>
												</div>
											</div>
											<div class="col-lg-4 col-md-2 col-sm-12">
												<div class="d-flex justify-content-between"> 
													<span>SCN55638273</span>
												</div>
											</div>
										</div>

									

									</div>
								</div>
								
							</div>
						</div>
					</div>
				</div>


				<div class="row">
					<div class="col-12">
						<div class="card mb-6">
							<div class="card-body">
								<div class="d-flex justify-content-between align-items-center">
									<a class="text-dark fs-4 " data-bs-toggle="collapse" href="#10" aria-expanded="false" aria-controls="10"> 
										<i class="fa-duotone fa-chevron-down"></i>
											Provost
										<span class="text-muted">(0)</span> 
									</a>
								</div>
								<div class="collapse" id="10">
									<div class="p-2 mt-4">
										

									</div>
								</div>
								
							</div>
						</div>
					</div>
				</div>

				<div class="col-12" style="display: flex; align-items: center; justify-content: center;">
					<button type="submit" id="submit-btn" class="btn btn-dark">Proceed <i class="fa-duotone fa-chevron-right"></i> </button>
				</div>
			</form>

		</div>
	</div>
</div>


<style>
		
	label {
	display: flex;
	cursor: pointer;
	font-weight: 500;
	position: relative;
	overflow: hidden;
	margin-bottom: 0.375em;
	/* Accessible outline */
	/* Remove comment to use */
	/*
		&:focus-within {
				outline: .125em solid $primary-color;
		}
	*/
	}
	label input {
	position: absolute;
	left: -9999px;
	}
	label input:checked + span {
	background-color: #d6d6e5;
	}
	label input:checked + span:before {
	box-shadow: inset 0 0 0 0.4375em #00005c;
	}
	label span {
	display: flex;
	align-items: center;
	padding: 0.375em 0.75em 0.375em 0.375em;
	border-radius: 99em;
	transition: 0.25s ease;
	}
	label span:hover {
	background-color: #d6d6e5;
	}
	label span:before {
	display: flex;
	flex-shrink: 0;
	content: "";
	background-color: #fff;
	width: 1.5em;
	height: 1.5em;
	border-radius: 50%;
	margin-right: 0.375em;
	transition: 0.25s ease;
	box-shadow: inset 0 0 0 0.125em #00005c;
	}
</style>


<script>
    $(document).ready(function () {

		let newElectionForm = document.getElementById('submit-form');
        newElectionForm.addEventListener('submit', newElectionCallback, true);

        function newElectionCallback(event) {
			event.preventDefault();
            var form = $('form#submit-form')[0]
            var formData = new FormData(form);

			iziToast.question({
				timeout: 0,
				close: false,
				overlay: true,
				displayMode: 'once',
				id: 'question',
				zindex: 999,
				title: 'Confirm you want to submit your votes. This can not be reversed!',
				position: 'center',
				buttons: [
					['<button><b>YES</b></button>', function (instance, toast) {
			
						$.post({
							url: "{{$urlHead.'/elections/process-voting'}}",
							data: formData,
							cache: false,
							contentType: false,
							processData: false,
							beforeSend :function(){
								$('#cover-spin').css('display','block');
								$('form#submit-form input').prop('disabled', true);
								$("#newElection-submit").html("<i class=''>Please wait.....</i>");
								$("#newElection-submit").attr("disabled","");
								$("#newElection-submit").removeAttr("type");           
							},
							success: function (response) {
								$('form#submit-form input').prop('disabled', false);
								$("#newElection-submit").html('Save');
								$("#newElection-submit").removeAttr("disabled");
								$("#newElection-submit").attr("type","submit");
								console.log(response);

								if($.isEmptyObject(response.error)){
									// console.log(response);
									switch(response) {
										case 'success':
											window.location = "";
											break;
										default:
										$('#cover-spin').css('display','none');
											iziToast.error({
												title: response,
												position: 'topCenter',
												theme: 'light',
												timeout: 20000,
											});
									}

								}else{
										$('#cover-spin').css('display','none');
									printErrorMsg(response.error);
								}
							}
						})
			
					}, true],
					['<button>CANCEL</button>', function (instance, toast) {
			
						instance.hide({ transitionOut: 'fadeOut' }, toast, 'button');
			
					}],
				],
			});

            
        }

		
    })


</script>
@endsection