<style>
 /* .accordion-body {
    background: #4477CE;
    border-radius: 0px 0px 5px 5px;
        } */
        .accordion-body:hover {
    color: #4477CE; /* Change text color on hover to a contrasting color */
    
}

 .accordion-button {
    background: #4477CE !important;}
.active-bg{
    color: #4477CE; 
    
    
}
.nav-item:hover {
        background: rgba(255, 255, 255, 0.2) !important;
    }
    @media (max-width: 1000px) {
        .accordion {
            margin-bottom:30px;
        }

        #content {
            display: block;
        }

        #wrapper {
            margin-top: 120px;
        }
        .card {
            height: 100%;
            margin-bottom:20px;
            
        }
        #mob_back{
            display:block !important;
        }
      
        
    }
    .accordion-a{
        color:black ;
    }
    
</style>
<div  class="col-md-3 accordion d-md-block  sidebar">
            <div class="position-sticky accordion-item">
            <h2 class="accordion-header">
      <button class="accordion-button fw-bold text-white" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
      <i class="fa-solid fs-5 me-2 fa-wrench"></i> System Settings
      </button>
    </h2>  <div id="collapseOne" class="accordion-collapse collapse show" data-bs-parent="#accordionExample">
    <a class="text-decoration-none fw-bold accordion-a"
                           href="settings/manage_otp"><div class="accordion-body <?php if (strpos($_SERVER['REQUEST_URI'], 'manage_otp') !== false) echo 'active-bg'; ?>">
   <i class="fas fa-key fs-6 me-2"></i> Manage OTP
                      </div> </a> 
    </div>
    </h2>  <div id="collapseOne" class="accordion-collapse collapse show" data-bs-parent="#accordionExample">
    <a class="text-decoration-none fw-bold accordion-a"
                           href=""><div class="accordion-body <?php if (strpos($_SERVER['REQUEST_URI'], 'manage_courses') !== false) echo 'active-bg'; ?>">
   <i class="fa-solid me-2 fs-6 fa-book"></i> Manage Courses
                      </div> </a> 
    </div>
    </h2>  <div id="collapseOne" class="accordion-collapse collapse show" data-bs-parent="#accordionExample">
    <a class="text-decoration-none fw-bold accordion-a"
                           href=""><div class="accordion-body <?php if (strpos($_SERVER['REQUEST_URI'], 'manage_users') !== false) echo 'active-bg'; ?>">
   <i class="fa-solid me-2 fs-6 fa-address-book"></i> Manage Users
                      </div> </a> 
    </div>
  </div>       
            </div>
       