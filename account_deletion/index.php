<!DOCTYPE html>
<html>
<head>
    <meta charset='utf-8'>
    <meta http-equiv='X-UA-Compatible' content='IE=edge'>
    <title>FundiShop</title>
    <meta name='viewport' content='width=device-width, initial-scale=1'>
    <link rel='stylesheet' type='text/css' media='screen' href="../account_deletion/style/styles.css">
   
</head>
<body>
    <div class="form-body">
        <div class="row">
            <div class="form-holder">
                <div class="form-content">
                    <div class="form-items">
                        <h3>Request Account Deletion</h3>
                        <p>Fill in the data below.</p>
                        <form class="requires-validation" method="POST" action="">
                            <input type="hidden" name="csrfmiddlewaretoken" value="tE4p3vCFq43kLdIGdcG4EZwH0wDcGcTDjMHEGgHeROSnY5LXqLGsodGRSihaoqWO">
                            
                            <div class="col-md-12">
                               <input class="form-control" type="text" name="name" placeholder="Full Name" required>
                               <!-- <div class="valid-feedback">Username field is valid!</div>
                               <div class="invalid-feedback">Username field cannot be blank!</div> -->
                            </div>
    
                            <div class="col-md-12">
                                <input class="form-control" type="email" name="email" placeholder="E-mail Address" required>
                                 <!-- <div class="valid-feedback">Email field is valid!</div>
                                 <div class="invalid-feedback">Email field cannot be blank!</div> -->
                            </div>
    
                            <div class="col-md-12">
                                <select class="form-select mt-3" name="reason" required>
                                    <option selected disabled value="">Reason</option>
                                    <option value="Im not interested">Im not interested.</option>
                                    <option value="In not fundi anymore">In not fundi</option>
                                    <option value="Other">Other</option>
                               </select>
                            </div>
                          
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="" id="invalidCheck" required>
                                <label class="form-check-label">I confirm that all data are correct</label>
                            </div>
                  
                            <div class="form-button mt-3 valid-feedback">
                                <button type="submit" class="btn btn-primary">Request Deletion</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    
</body>
</html>