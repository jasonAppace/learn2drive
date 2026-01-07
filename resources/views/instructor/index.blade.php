@extends('layout.instructor.master')

<style>
  .table td,
  .table th {
    flex: 1;
    /* width: 100% !important; */
    min-width: 60px !important;
    word-wrap: break-word;
  }

  td {
    white-space: normal;
    word-wrap: break-word;
    max-width: 300px !important;
    overflow: hidden;
  }

  .BG_SET {
    background: url('assets/images/Frame 2147224848.png') no-repeat center center;
    background-size: cover;
  }

  .round-img {
    width: 50px;
    height: 50px;
    border-radius: 50%;
  }

  li.Notification-li {
    list-style: none;
    padding: 8px 20px;
  }

  .notificationBtn {
    width: 35px;
    height: 35px;
    background: #fff;
    display: flex;
    justify-content: center;
    align-items: center;
    border-radius: 5px;
  }

  .NotificationText {
    display: flex;
    flex-direction: column;
    justify-content: center;
  }

  li.Notification-li:hover {
    background: #ff691b;
  }

  .NotificationCheckBox {
    display: none;
  }

  li.Notification-li:hover .NotificationCheckBox {
    display: block;
  }

  .Icon-BG {
    width: 50px;
    height: 50px;
    background: #ff691b;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 5px;
  }
</style>

@section('content')
      <div class="">
        <!--breadcrumb-->
        <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
          <div class="   pe-3" style="font-size: 20px;">Hi, John Welcome Back!</div>
          <div class="ms-auto">
            <div class="btn-group">
              <!-- <a href="CreateJob.php" type="button" class="btn btn-primary"></a> -->
            </div>
          </div>
        </div>
        <!--end breadcrumb-->
        <hr>

        <div class="row row-cols-1 row-cols-lg-2 row-cols-xl-2 row-cols-xxl-4 BG_SET mb-4">
          <div class="col h-100">
            <div class="card overflow-hidden radius-10">
              <div class="card-body">
                <div class="d-flex align-items-stretch justify-content-between overflow-hidden">
                  <div class="w-70">
                    <p>Total Bookings</p>
                    <h4 class="">82</h4>
                  </div>
                  <div class="w-30 d-flex justify-content-end">
                    <div class="Icon-BG">
                    <i class="fa-regular fa-calendar-check" style="color: #fff; font-size: 20px;"></i>
                    </div>
                  </div>
                </div>
                <div class="d-flex align-items-stretch justify-content-between overflow-hidden">
                  <div class="w-100 d-flex">
                    <p class="mb-3  text-success"><i class="bi bi-arrow-up"></i> + 8.2% </p>
                    <p> Up from yesterday</p>
                    <!-- <div id="chart4"></div> -->
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="col h-100">
            <div class="card overflow-hidden radius-10">
              <div class="card-body">
                <div class="d-flex align-items-stretch justify-content-between overflow-hidden">
                  <div class="w-70">
                    <p>KMS Driven</p>
                    <h4 class="">143</h4>
                  </div>
                  <div class="w-30 d-flex justify-content-end">
                    <div class="Icon-BG">
                    <i class="fa-solid fa-car" style="color: #fff; font-size: 20px;"></i>
                    </div>
                  </div>
                </div>
                <div class="d-flex align-items-stretch justify-content-between overflow-hidden">
                  <div class="w-100 d-flex">
                    <p class="mb-3  text-success"><i class="bi bi-arrow-up"></i> + 56 </p>
                    <p> Up from last year</p>
                    <!-- <div id="chart4"></div> -->
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="col h-100">
            <div class="card overflow-hidden radius-10">
              <div class="card-body">
                <div class="d-flex align-items-stretch justify-content-between overflow-hidden">
                  <div class="w-70">
                    <p>Hours Worked</p>
                    <h4 class="">246</h4>
                  </div>
                  <div class="w-30 d-flex justify-content-end">
                    <div class="Icon-BG">
                    <i class="fa-solid fa-hourglass-half" style="color: #fff; font-size: 20px;"></i>
                    </div>
                  </div>
                </div>
                <div class="d-flex align-items-stretch justify-content-between overflow-hidden">
                  <div class="w-100 d-flex">
                    <p class="mb-3  text-success"><i class="bi bi-arrow-up"></i> + 4.3% </p>
                    <p> Down from yesterday</p>
                    <!-- <div id="chart4"></div> -->
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="col h-100">
            <div class="card overflow-hidden radius-10">
              <div class="card-body">
                <div class="d-flex align-items-stretch justify-content-between overflow-hidden">
                  <div class="w-70">
                    <p>Earning</p>
                    <h4 class="">$8000.00</h4>
                  </div>
                  <div class="w-30 d-flex justify-content-end">
                    <div class="Icon-BG">
                    <i class="fa-solid fa-dollar-sign" style="color: #fff; font-size: 20px;"></i>
                    </div>
                  </div>
                </div>
                <div class="d-flex align-items-stretch justify-content-between overflow-hidden">
                  <div class="w-100 d-flex">
                    <p class="mb-3  text-success"><i class="bi bi-arrow-up"></i> + 1.8% </p>
                    <p> Up from yesterday</p>
                    <!-- <div id="chart4"></div> -->
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div><!--end row-->
      </div>


      <div class="row">
        <div class="col-12 col-lg-12 col-xl-12 d-flex">
          <div class="card radius-10 w-100">
            <div class="card-body">
              <h6 class="mb-0 text-uppercase">Todays Bookings</h6>
              <hr>
              <div class="table-responsive">
                <table id="example" class="table table-striped table-bordered" style="width:100%">
                  <thead>
                    <tr>
                      <th>Name</th>
                      <th>Time</th>
                      <th>Booking Date</th>
                      <th>Status</th>
                      <th>Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr>
                      <td>
                        <div class="tableContent d-flex align-items-center">Joshua Bennett</div>
                      </td>
                      <td>
                        <div class="tableContent d-flex align-items-center">03:30 PM To 05:30 PM</div>
                      </td>
                      <td>
                        <div class="tableContent d-flex align-items-center">3/17/25, 11:00am</div>
                      </td>
                      <td>
                        <div class="tableContent d-flex align-items-center"><span class="badge rounded-pill bg-success">Active</span></div>
                      </td>
                      <td class="">
                        <div class="tableContent d-flex align-items-center">
                          <div class="btn-group">
                            <!-- <a href="ViewJobDetail.php" type="button" class="btn btn-outline-dark"><i class="lni lni-eye"></i></a> -->
                            <button type="button" class="btn btn-outline-dark"><i class="fadeIn animated bx bx-trash"></i></button>
                          </div>
                        </div>
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
      </div><!--end row-->

   


@endsection