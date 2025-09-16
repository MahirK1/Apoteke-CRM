<!DOCTYPE html>
<html data-bs-theme="light" lang="en-US" dir="ltr">

  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">


    <!-- ===============================================-->
    <!--    Document Title-->
    <!-- ===============================================-->
    <title>Posjete Apoteka | CRM Dashboard</title>


    <!-- ===============================================-->
    <!--    Favicons-->
    <!-- ===============================================-->
    <link rel="apple-touch-icon" sizes="180x180" href="../assets/img/favicons/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="../assets/img/favicons/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="../assets/img/favicons/favicon-16x16.png">
    <link rel="shortcut icon" type="image/x-icon" href="../assets/img/favicons/favicon.ico">
    <link rel="manifest" href="../assets/img/favicons/manifest.json">
    <meta name="msapplication-TileImage" content="../assets/img/favicons/mstile-150x150.png">
    <meta name="theme-color" content="#ffffff">
    <script src="../assets/js/config.js"></script>
    <script src="../vendors/simplebar/simplebar.min.js"></script>


    <!-- ===============================================-->
    <!--    Stylesheets-->
    <!-- ===============================================-->
    <link href="../vendors/leaflet/leaflet.css" rel="stylesheet">
    <link href="../vendors/leaflet.markercluster/MarkerCluster.css" rel="stylesheet">
    <link href="../vendors/leaflet.markercluster/MarkerCluster.Default.css" rel="stylesheet">
    <link href="../vendors/flatpickr/flatpickr.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,500,600,700%7cPoppins:300,400,500,600,700,800,900&amp;display=swap" rel="stylesheet">
    <link href="../vendors/simplebar/simplebar.min.css" rel="stylesheet">
    <link href="../assets/css/theme-rtl.css" rel="stylesheet" id="style-rtl">
    <link href="../assets/css/theme.css" rel="stylesheet" id="style-default">
    <link href="../assets/css/user-rtl.css" rel="stylesheet" id="user-style-rtl">
    <link href="../assets/css/user.css" rel="stylesheet" id="user-style-default">
    <script>
      var isRTL = JSON.parse(localStorage.getItem('isRTL'));
      if (isRTL) {
        var linkDefault = document.getElementById('style-default');
        var userLinkDefault = document.getElementById('user-style-default');
        linkDefault.setAttribute('disabled', true);
        userLinkDefault.setAttribute('disabled', true);
        document.querySelector('html').setAttribute('dir', 'rtl');
      } else {
        var linkRTL = document.getElementById('style-rtl');
        var userLinkRTL = document.getElementById('user-style-rtl');
        linkRTL.setAttribute('disabled', true);
        userLinkRTL.setAttribute('disabled', true);
      }
    </script>
  </head>


  <body>

    <!-- ===============================================-->
    <!--    Main Content-->
    <!-- ===============================================-->
    <main class="main" id="top">
      <div class="container" data-layout="container">
        <script>
          var isFluid = JSON.parse(localStorage.getItem('isFluid'));
          if (isFluid) {
            var container = document.querySelector('[data-layout]');
            container.classList.remove('container');
            container.classList.add('container-fluid');
          }
        </script>
        <?php 
        include ("sidebar.php");
        include ("topnav.php");
        
        ?>
        
        <div class="row mb-3">
          <div class="col">
            <div class="card bg-100 shadow-none border">
              <div class="row gx-0 flex-between-center">
                <div class="col-sm-auto d-flex align-items-center"><img class="ms-n2" src="../assets/img/illustrations/crm-bar-chart.png" alt="" width="90" />
                  <div>
                    <h6 class="text-primary fs-10 mb-0">Dobrodošao </h6>
                    <h4 class="text-primary fw-bold mb-0">'${user}'e <span class="text-info fw-medium"></span></h4>
                  </div><img class="ms-n4 d-md-none d-lg-block" src="../assets/img/illustrations/crm-line-chart.png" alt="" width="150" />
                </div>
                <div class="col-md-auto p-3">
                  <form class="row align-items-center g-3">
                    <div class="col-auto">
                      <h6 class="text-700 mb-0">Prikži podatke: </h6>
                    </div>
                    <div class="col-md-auto position-relative">
                      <input class="form-control form-control-sm datetimepicker ps-4" id="CRMDateRange" type="text" data-options="{&quot;mode&quot;:&quot;range&quot;,&quot;dateFormat&quot;:&quot;M d&quot;,&quot;disableMobile&quot;:true , &quot;defaultDate&quot;: [&quot;Sep 03&quot;, &quot;Sep 10&quot;] }" /><span class="fas fa-calendar-alt text-primary position-absolute top-50 translate-middle-y ms-2"> </span>
                    </div>
                  </form>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="row mb-3 g-3">
          <div class="col-lg-12 col-xxl-9">
            <div class="card mb-3">
              <div class="card-body">
                <div class="row">
                  <div class="col-lg-4 border-end-lg border-bottom border-bottom-lg-0 pb-3 pb-lg-0">
                    <div class="d-flex flex-between-center mb-3">
                      <div class="d-flex align-items-center">
                        <div class="icon-item icon-item-sm bg-primary-subtle shadow-none me-2 bg-primary-subtle"><span class="fs-11 fas fa-phone text-primary"></span></div>
                        <h6 class="mb-0">New Contact</h6>
                      </div>
                      <div class="dropdown font-sans-serif btn-reveal-trigger">
                        <button class="btn btn-link text-600 btn-sm dropdown-toggle dropdown-caret-none btn-reveal" type="button" id="dropdown-new-contact" data-bs-toggle="dropdown" data-boundary="viewport" aria-haspopup="true" aria-expanded="false"><span class="fas fa-ellipsis-h fs-11"></span></button>
                        <div class="dropdown-menu dropdown-menu-end border py-2" aria-labelledby="dropdown-new-contact"><a class="dropdown-item" href="#!">View</a><a class="dropdown-item" href="#!">Export</a>
                          <div class="dropdown-divider"></div><a class="dropdown-item text-danger" href="#!">Remove</a>
                        </div>
                      </div>
                    </div>
                    <div class="d-flex">
                      <div class="d-flex">
                        <p class="font-sans-serif lh-1 mb-1 fs-5 pe-2">15%</p>
                        <div class="d-flex flex-column"> <span class="me-1 text-success fas fa-caret-up text-primary"></span>
                          <p class="fs-11 mb-0 text-nowrap">2500 vs 2683 </p>
                        </div>
                      </div>
                      <div class="echart-crm-statistics w-100 ms-2" data-echart-responsive="true" data-echarts='{"tooltip":{"trigger":"axis"},"xAxis":{"type":"category","data":["June 01","June 02","June 03","June 04","June 05","June 06","June 07"]},"series":[{"type":"line","data":[220,230,150,175,200,170,70,160],"color":"#2c7be5","areaStyle":{"color":{"colorStops":[{"offset":0,"color":"#2c7be53A"},{"offset":1,"color":"#2c7be50A"}]}}}],"grid":{"bottom":"-10px"}}'></div>
                    </div>
                  </div>
                  <div class="col-lg-4 border-end-lg border-bottom border-bottom-lg-0 py-3 py-lg-0">
                    <div class="d-flex flex-between-center mb-3">
                      <div class="d-flex align-items-center">
                        <div class="icon-item icon-item-sm bg-primary-subtle shadow-none me-2 bg-info-subtle"><span class="fs-11 fas fa-user text-info"></span></div>
                        <h6 class="mb-0">New Users</h6>
                      </div>
                      <div class="dropdown font-sans-serif btn-reveal-trigger">
                        <button class="btn btn-link text-600 btn-sm dropdown-toggle dropdown-caret-none btn-reveal" type="button" id="dropdown-new-users" data-bs-toggle="dropdown" data-boundary="viewport" aria-haspopup="true" aria-expanded="false"><span class="fas fa-ellipsis-h fs-11"></span></button>
                        <div class="dropdown-menu dropdown-menu-end border py-2" aria-labelledby="dropdown-new-users"><a class="dropdown-item" href="#!">View</a><a class="dropdown-item" href="#!">Export</a>
                          <div class="dropdown-divider"></div><a class="dropdown-item text-danger" href="#!">Remove</a>
                        </div>
                      </div>
                    </div>
                    <div class="d-flex">
                      <div class="d-flex">
                        <p class="font-sans-serif lh-1 mb-1 fs-5 pe-2">13%</p>
                        <div class="d-flex flex-column"> <span class="me-1 text-success fas fa-caret-up text-success"></span>
                          <p class="fs-11 mb-0 text-nowrap">1635 vs 863 </p>
                        </div>
                      </div>
                      <div class="echart-crm-statistics w-100 ms-2" data-echart-responsive="true" data-echarts='{"tooltip":{"trigger":"axis"},"xAxis":{"type":"category","data":["June 01","June 02","June 03","June 04","June 05","June 06","June 07"]},"series":[{"type":"line","data":[90,160,150,120,230,155,220,240],"color":"#27bcfd","areaStyle":{"color":{"colorStops":[{"offset":0,"color":"#27bcfd3A"},{"offset":1,"color":"#27bcfd0A"}]}}}],"grid":{"bottom":"-10px"}}'></div>
                    </div>
                  </div>
                  <div class="col-lg-4 pt-3 pt-lg-0">
                    <div class="d-flex flex-between-center mb-3">
                      <div class="d-flex align-items-center">
                        <div class="icon-item icon-item-sm bg-primary-subtle shadow-none me-2 bg-success-subtle"><span class="fs-11 fas fa-bolt text-success"></span></div>
                        <h6 class="mb-0">New Leads</h6>
                      </div>
                      <div class="dropdown font-sans-serif btn-reveal-trigger">
                        <button class="btn btn-link text-600 btn-sm dropdown-toggle dropdown-caret-none btn-reveal" type="button" id="dropdown-new-leads" data-bs-toggle="dropdown" data-boundary="viewport" aria-haspopup="true" aria-expanded="false"><span class="fas fa-ellipsis-h fs-11"></span></button>
                        <div class="dropdown-menu dropdown-menu-end border py-2" aria-labelledby="dropdown-new-leads"><a class="dropdown-item" href="#!">View</a><a class="dropdown-item" href="#!">Export</a>
                          <div class="dropdown-divider"></div><a class="dropdown-item text-danger" href="#!">Remove</a>
                        </div>
                      </div>
                    </div>
                    <div class="d-flex">
                      <div class="d-flex">
                        <p class="font-sans-serif lh-1 mb-1 fs-5 pe-2">16%</p>
                        <div class="d-flex flex-column"> <span class="me-1 text-success fas fa-caret-down text-danger"></span>
                          <p class="fs-11 mb-0 text-nowrap">1423 vs 256 </p>
                        </div>
                      </div>
                      <div class="echart-crm-statistics w-100 ms-2" data-echart-responsive="true" data-echarts='{"tooltip":{"trigger":"axis"},"xAxis":{"type":"category","data":["June 01","June 02","June 03","June 04","June 05","June 06","June 07"]},"series":[{"type":"line","data":[200,150,175,130,150,115,130,100],"color":"#00d27a","areaStyle":{"color":{"colorStops":[{"offset":0,"color":"#00d27a3A"},{"offset":1,"color":"#00d27a0A"}]}}}],"grid":{"bottom":"-10px"}}'></div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="card">
              <div class="card-header d-flex flex-between-center ps-0 py-0 border-bottom">
                <ul class="nav nav-tabs border-0 flex-nowrap tab-active-caret" id="crm-revenue-chart-tab" role="tablist" data-tab-has-echarts="data-tab-has-echarts">
                  <li class="nav-item" role="presentation"><a class="nav-link py-3 mb-0 active" id="crm-revenue-tab" data-bs-toggle="tab" href="#crm-revenue" role="tab" aria-controls="crm-revenue" aria-selected="true">Revenue</a></li>
                  <li class="nav-item" role="presentation"><a class="nav-link py-3 mb-0" id="crm-users-tab" data-bs-toggle="tab" href="#crm-users" role="tab" aria-controls="crm-users" aria-selected="false">Users</a></li>
                  <li class="nav-item" role="presentation"><a class="nav-link py-3 mb-0" id="crm-deals-tab" data-bs-toggle="tab" href="#crm-deals" role="tab" aria-controls="crm-deals" aria-selected="false">Deals</a></li>
                  <li class="nav-item" role="presentation"><a class="nav-link py-3 mb-0" id="crm-profit-tab" data-bs-toggle="tab" href="#crm-profit" role="tab" aria-controls="crm-profit" aria-selected="false">Profit</a></li>
                </ul>
                <div class="dropdown font-sans-serif btn-reveal-trigger">
                  <button class="btn btn-link text-600 btn-sm dropdown-toggle dropdown-caret-none btn-reveal" type="button" id="dropdown-session-by-country" data-bs-toggle="dropdown" data-boundary="viewport" aria-haspopup="true" aria-expanded="false"><span class="fas fa-ellipsis-h fs-11"></span></button>
                  <div class="dropdown-menu dropdown-menu-end border py-2" aria-labelledby="dropdown-session-by-country"><a class="dropdown-item" href="#!">View</a><a class="dropdown-item" href="#!">Export</a>
                    <div class="dropdown-divider"></div><a class="dropdown-item text-danger" href="#!">Remove</a>
                  </div>
                </div>
              </div>
              <div class="card-body">
                <div class="row g-1">
                  <div class="col-xxl-3">
                    <div class="row g-0 my-2">
                      <div class="col-md-6 col-xxl-12">
                        <div class="border-bottom-xxl border-200 mb-2">
                          <h2 class="text-primary">$37,950</h2>
                          <p class="fs-11 text-500 fw-semi-bold mb-0"><span class="fas fa-circle text-primary me-2"></span>Closed Amount</p>
                          <p class="fs-11 text-500 fw-semi-bold"><span class="fas fa-circle text-warning me-2"></span>Revenue Goal</p>
                        </div>
                        <div class="form-check form-check-inline me-2">
                          <input class="form-check-input" id="crmInbound" type="radio" name="bound" value="inbound" Checked="Checked" />
                          <label class="form-check-label" for="crmInbound">Inbound</label>
                        </div>
                        <div class="form-check form-check-inline">
                          <input class="form-check-input" id="outbound" type="radio" name="bound" value="outbound" />
                          <label class="form-check-label" for="outbound">Outbound</label>
                        </div>
                      </div>
                      <div class="col-md-6 col-xxl-12 py-2">
                        <div class="row mx-0">
                          <div class="col-6 border-end border-bottom py-3">
                            <h5 class="fw-normal text-600">$4.2k</h5>
                            <h6 class="text-500 mb-0">Email</h6>
                          </div>
                          <div class="col-6 border-bottom py-3">
                            <h5 class="fw-normal text-600">$5.6k</h5>
                            <h6 class="text-500 mb-0">Social</h6>
                          </div>
                          <div class="col-6 border-end py-3">
                            <h5 class="fw-normal text-600">$6.7k</h5>
                            <h6 class="text-500 mb-0">Call</h6>
                          </div>
                          <div class="col-6 py-3">
                            <h5 class="fw-normal text-600">$2.3k</h5>
                            <h6 class="text-500 mb-0">Other</h6>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="col-xxl-9">
                    <div class="tab-content">
                      <!-- Find the JS file for the following chart at: src/js/charts/echarts/crm-revenue.js-->
                      <!-- If you are not using gulp based workflow, you can find the transpiled code at: public/assets/js/theme.js-->
                      <div class="tab-pane active" id="crm-revenue" role="tabpanel" aria-labelledby="crm-revenue-tab">
                        <div class="echart-crm-revenue" data-echart-responsive="true" data-echart-tab="data-echart-tab" style="height:320px;"></div>
                      </div>
                      <div class="tab-pane" id="crm-users" role="tabpanel" aria-labelledby="crm-users-tab">
                        <div class="echart-crm-users" data-echart-responsive="true" data-echart-tab="data-echart-tab" style="height:320px;"></div>
                      </div>
                      <div class="tab-pane" id="crm-deals" role="tabpanel" aria-labelledby="crm-deals-tab">
                        <div class="echart-crm-deals" data-echart-responsive="true" data-echart-tab="data-echart-tab" style="height:320px;"></div>
                      </div>
                      <div class="tab-pane" id="crm-profit" role="tabpanel" aria-labelledby="crm-profit-tab">
                        <div class="echart-crm-profit" data-echart-responsive="true" data-echart-tab="data-echart-tab" style="height:320px;"></div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-xxl-3">
            <div class="card">
              <div class="card-header d-flex flex-between-center py-2 border-bottom">
                <h6 class="mb-0">Most Leads</h6>
                <div class="dropdown font-sans-serif btn-reveal-trigger">
                  <button class="btn btn-link text-600 btn-sm dropdown-toggle dropdown-caret-none btn-reveal" type="button" id="dropdown-most-leads" data-bs-toggle="dropdown" data-boundary="viewport" aria-haspopup="true" aria-expanded="false"><span class="fas fa-ellipsis-h fs-11"></span></button>
                  <div class="dropdown-menu dropdown-menu-end border py-2" aria-labelledby="dropdown-most-leads"><a class="dropdown-item" href="#!">View</a><a class="dropdown-item" href="#!">Export</a>
                    <div class="dropdown-divider"></div><a class="dropdown-item text-danger" href="#!">Remove</a>
                  </div>
                </div>
              </div>
              <div class="card-body d-flex flex-column justify-content-between">
                <div class="row align-items-center">
                  <div class="col-md-5 col-xxl-12 mb-xxl-1">
                    <div class="position-relative">
                      <!-- Find the JS file for the following chart at: src/js/charts/echarts/most-leads.js-->
                      <!-- If you are not using gulp based workflow, you can find the transpiled code at: public/assets/js/theme.js-->
                      <div class="echart-most-leads my-2" data-echart-responsive="true"></div>
                      <div class="position-absolute top-50 start-50 translate-middle text-center">
                        <p class="fs-10 mb-0 text-400 font-sans-serif fw-medium">Total</p>
                        <p class="fs-6 mb-0 font-sans-serif fw-medium mt-n2">15.6k</p>
                      </div>
                    </div>
                  </div>
                  <div class="col-xxl-12 col-md-7">
                    <hr class="mx-nx1 mb-0 d-md-none d-xxl-block" />
                    <div class="d-flex flex-between-center border-bottom py-3 pt-md-0 pt-xxl-3">
                      <div class="d-flex"><img class="me-2" src="../assets/img/crm/email.svg " width="16" height="16" alt="..." />
                        <h6 class="text-700 mb-0">Email </h6>
                      </div>
                      <p class="fs-10 text-500 mb-0 fw-semi-bold">5200 vs 1052</p>
                      <h6 class="text-700 mb-0">54%</h6>
                    </div>
                    <div class="d-flex flex-between-center border-bottom py-3">
                      <div class="d-flex"><img class="me-2" src="../assets/img/crm/social.svg " width="16" height="16" alt="..." />
                        <h6 class="text-700 mb-0">Social </h6>
                      </div>
                      <p class="fs-10 text-500 mb-0 fw-semi-bold">5623 vs 4929</p>
                      <h6 class="text-700 mb-0">27%</h6>
                    </div>
                    <div class="d-flex flex-between-center border-bottom py-3">
                      <div class="d-flex"><img class="me-2" src="../assets/img/crm/call.svg " width="16" height="16" alt="..." />
                        <h6 class="text-700 mb-0">Call </h6>
                      </div>
                      <p class="fs-10 text-500 mb-0 fw-semi-bold">2535 vs 1486</p>
                      <h6 class="text-700 mb-0">4%</h6>
                    </div>
                    <div class="d-flex flex-between-center border-bottom py-3 border-bottom-0 pb-0">
                      <div class="d-flex"><img class="me-2" src="../assets/img/crm/other.svg " width="16" height="16" alt="..." />
                        <h6 class="text-700 mb-0">Other </h6>
                      </div>
                      <p class="fs-10 text-500 mb-0 fw-semi-bold">256 vs 189</p>
                      <h6 class="text-700 mb-0">13%</h6>
                    </div>
                  </div>
                </div>
              </div>
              <div class="card-footer bg-body-tertiary p-0"><a class="btn btn-sm btn-link d-block py-2" href="#!">View all<span class="fas fa-chevron-right ms-1 fs-11"></span></a></div>
            </div>
          </div>
          <div class="col-xxl-6">
            <div id="map" style="height:500px"></div>
          </div>
          <div class="col-xxl-6">
            <div class="card overflow-hidden">
              <div class="card-header">
                <h6 class="mb-0">Deal Forecast by Owner</h6>
              </div>
              <div class="card-body p-0">
                <div class="table-responsive scrollbar">
                  <table class="table mb-0 fs-10 border-200 table-borderless">
                    <thead class="bg-200">
                      <tr>
                        <th class="text-800 text-nowrap">Komercijalista</th>
                        <th class="text-800 text-center text-nowrap">Broj posjeta</th>
                        <th class="text-800 text-center text-nowrap">Zakazane posjete</th>
                        <th class="text-800 text-end text-nowrap">Završene posjete</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr class="border-bottom border-200">
                        <td class="align-middle font-sans-serif fw-medium text-nowrap"><a href="../app/e-commerce/customer-details.html">Omar Mocevic</a></td>
                        <td class="align-middle text-center">12</td>
                        <td class="align-middle text-center">5</td>
                        <td class="align-middle text-center">7</td>
                      </tr>
                      <tr class="border-bottom border-200">
                        <td class="align-middle font-sans-serif fw-medium text-nowrap"><a href="../app/e-commerce/customer-details.html">Ridvan Hasenay</a></td>
                        <td class="align-middle text-center">10</td>
                        <td class="align-middle text-center">5</td>
                        <td class="align-middle text-center">5</td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>
        </div>
    </main>
          <footer class="footer">
            <div class="row g-0 justify-content-between fs-10 mt-4 mb-3">
              <div class="col-12 col-sm-auto text-center">
                <p class="mb-0 text-600">Posjeta Apoteka Dashboard<span class="d-none d-sm-inline-block">| </span><br class="d-sm-none" /> 2025 &copy; <a href="https://italgroup.ba">italgroup d.o.o</a></p>
              </div>
              <div class="col-12 col-sm-auto text-center">
                <p class="mb-0 text-600">v1.0.0</p>
              </div>
            </div>
          </footer>
        </div>
        
        


    <!-- ===============================================-->
    <!--    JavaScripts-->
    <!-- ===============================================-->
    <script src="../vendors/popper/popper.min.js"></script>
    <script src="../vendors/bootstrap/bootstrap.min.js"></script>
    <script src="../vendors/anchorjs/anchor.min.js"></script>
    <script src="../vendors/is/is.min.js"></script>
    <script src="../vendors/chart/chart.umd.js"></script>
    <script src="../vendors/leaflet/leaflet.js"></script>
    <script src="../vendors/leaflet.markercluster/leaflet.markercluster.js"></script>
    <script src="../vendors/leaflet.tilelayer.colorfilter/leaflet-tilelayer-colorfilter.min.js"></script>
    <script src="../vendors/countup/countUp.umd.js"></script>
    <script src="../vendors/echarts/echarts.min.js"></script>
    <script src="../assets/data/world.js"></script>
    <script src="../vendors/dayjs/dayjs.min.js"></script>
    <script src="../vendors/flatpickr/flatpickr.min.js"></script>
    <script src="../vendors/fontawesome/all.min.js"></script>
    <script src="../vendors/lodash/lodash.min.js"></script>
    <script src="../vendors/list.js/list.min.js"></script>
    <script src="../assets/js/theme.js"></script>

  </body>

</html>