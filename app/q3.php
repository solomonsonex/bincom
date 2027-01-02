<?php
require_once __DIR__ . '/../core/conn.php';
require_once __DIR__ . '/modules/Lists.php';
$states = (new Lists($conn))->getStates();
$lgas = (new Lists($conn))->getLgas('25');

$parties = (new Lists($conn))->getParty();
// $wards = (new Lists($conn))->getWards();

// var_dump($states, $lgas, $pollingUnits, $wards)

$title = "Upload Election results";
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Individual Polling Unit Result</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
    <link rel="stylesheet" href="assets/css/style.css">

</head>

<body>
    <?php require_once 'header.php' ?>

    <main>
        <section class="container my-5 mx-auto row">
            <form action="" class="mx-auto col-8">
                <div class="container row mx-auto">
                    <fieldset class="col-6 col-md-3 mb-3">
                        <label for=""> State </label>
                        <select name="" id="states" class='form-select' onchange="handle_on_change('lgas', this.value)">
                            <option value=""> -- SELECT -- </option>
                            <?php if (!empty($states)): ?>
                                <?php foreach ($states as $s): ?>
                                    <option <?php if ($s['id'] == '25') echo 'selected'; ?> value="<?= $s['id'] ?>"><?= $s['name'] ?></option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </fieldset>
                    <fieldset class="col-6 col-md-3 mb-3">
                        <label for=""> LGA </label>
                        <select name="" id="lgas" class='form-select' onchange="handle_on_change('wards', this.value)">
                            <option value=""> -- SELECT -- </option>
                            <?php if (!empty($lgas)): ?>
                                <?php foreach ($lgas as $l): ?>
                                    <option value="<?= $l['id'] ?>"><?= $l['name'] ?></option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </fieldset>
                    <fieldset class="col-6 col-md-3 mb-3">
                        <label for=""> WARD </label>
                        <select name="" id="wards" class='form-select' onchange="handle_on_change('polling_units', this.value)">
                            <option value=""> -- SELECT -- </option>
                        </select>
                    </fieldset>
                    <fieldset class="col-6 col-md-3 mb-3">
                        <label for=""> POLLING UNIT </label>
                        <select name="" id="polling_units" class='form-select'>
                            <option value=""> -- SELECT -- </option>
                        </select>
                    </fieldset>
                </div>
            </form>
        </section>

        <!-- table  -->
        <section id="" class="container table-responsive my-5 row mx-auto">
            <div class="col-8 mx-auto">

                <div class="table-container">
                    <div class="card shadow overflow-hidden">
                        <div class="bg-success text-light p-3">
                            <h6>UPLOAD PORTAL</h6>
                            <div id="brief" class='d-flex gap-2 justify-content-between'></div>
                        </div>
                        <div class="p-3">
                            <table class="container">
                                <thead>
                                    <tr>
                                        <td colspan="3">
                                            <div class='d-flex gap-2 justify-content-between  py-1'>
                                                <div class="d-flex gap-3 align-items-center">
                                                    <label for="" class='fw-bold'> Save empty values</label>
                                                    <input type="checkbox" class='form-check'>
                                                </div>
                                                <button class='btn btn-success' onclick="submitResult()"> SAVE ALL </button>
                                            </div>
                                        </td>
                                    </tr>
                                </thead>

                                <tbody id="table_body">
                                    <?php if (!empty($parties)): ?>
                                        <?php foreach ($parties as $i => $p): ?>

                                            <tr>
                                                <th><?= ($i + 1) ?></th>
                                                <td><?= ($p['partyname']) ?></td>
                                                <td>
                                                    <div class="d-flex gap-2">
                                                        <input id='<?= $p['partyname'] ?>' class='form-control' type="number" placeholder="<?= $p['partyname'] ?>">
                                                        <button class='btn btn-success' onclick="submitResult('<?= $p['partyname'] ?>')"> Submit </button>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                                <tr>
                                    <td colspan="3">
                                        <div class='text-end py-3'> <button class='btn btn-success' onclick="submitResult()"> SAVE ALL </button> </div>
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>


</body>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src='assets/js/js.js'></script>
<script>
    $ = (s) => document.querySelector(s)
    let s_select = $('#state')
    let l_select = $('#lga')
    let w_select = $('#ward')
    let p_select = $('#polling_unit')



    function handle_on_change(action, value) {
        request_handler({
                url: `api/lists.php?value=${value}&action=${action}`,
            })
            .then(r => {
                let t = "<option value=''> -- SELECT -- </option>"

                $(`#action`)
                if (r.status && r.data.length > 0) {
                    r.data.forEach(d => {
                        t += `<option value="${d.id}">${d.name}</option>`
                    })
                } else {
                    t = `<option value=""> -- NO DATA -- </option>`
                    empty_selects(action)
                }
                $(`#${action}`).innerHTML = t
            })
            .catch(e => console.log(e))
    }


    function submitResult(party = null) {
        let pu = $('#polling_units').value.trim()
        const check = document.querySelector('input[type="checkbox"]');
        if(!pu){
            Swal.fire({
                icon:'error',
                html:"<b> Opps</b> <br> <p> Please select Polling Unit</p>"
            })
            return
        }
        let data = []
        if (party) {
            let value = document.querySelector(`#${party}`).value.trim()
            data = [{
                party: party,
                votes: Number(value)
            }]
        } else {
            data = []
            let i = document.querySelectorAll('table input[type="number"]');
            i.forEach(x => {
                item = {
                    party: x.id,
                    votes: x.value.trim()
                }
                if(check.checked){
                    data.push(item)
                }else{
                    if(!item.votes == '') data.push(item)
                }

            })
        }
        const results = {
            pu:pu,
            data:data
        }
        send_data(results)
        
    }

    function send_data(records){
        // console.log(records)
        let data = {
            url:"api/upload_result.php", 
            options:{
                body:JSON.stringify(records),
                method:'POST'
            }
        }
        console.log(data)
        request_handler(data)
        .then(r =>{
            Swal.fire(
               {
                icon:r.status ? 'success':'error',
                title: r.status ? "Success" :'Error',
                 html:r.message

               }
            )
        })
    }
</script>

</html>