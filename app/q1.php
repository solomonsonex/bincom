<?php
require_once __DIR__ . '/../core/conn.php';
require_once __DIR__ . '/modules/Lists.php';
$states = (new Lists($conn))->getStates();
$lgas = (new Lists($conn))->getLgas('25');

// $pollingUnits = (new Lists($conn))->getPollingUnits();
// $wards = (new Lists($conn))->getWards();

// var_dump($lgas)
// var_dump($states, $lgas, $pollingUnits, $wards)

$title = "Individual Polling Unit Result";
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
                        <select name="" id="polling_units" class='form-select' onchange="load_table(this.value)">
                            <option value=""> -- SELECT -- </option>
                        </select>
                    </fieldset>
                </div>
            </form>
        </section>

        <!-- table  -->
        <section id="table_section" class="container table-responsive my-5 row mx-auto">
            <div class="col-8 mx-auto">

                <div class="table-container">
                    <div class="card shadow overflow-hidden">
                        <div class="bg-success text-light p-3">
                            <h6>POLLING UNIT RESULT</h6>
                            <div id="brief" class='d-flex gap-2 justify-content-between'></div>
                        </div>
                        <table class="table table-hover table-success">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>PARTY</th>
                                    <th>VOTES</th>
                                </tr>
                            </thead>
                            <tbody id="table_body"></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </section>
    </main>


</body>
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
                console.log(r)
                $(`#${action}`).innerHTML = t
            })
            .catch(e => console.log(e))
    }
    // handle_on_change('lgas', '25')



    function load_table(value) {
        table = $('#table_section')
        if (!value) {
            table.style.transform = 'scale(0)'
            return
        }
        const s = $('#states option:checked')?.textContent || '';
        const l = $('#lgas option:checked')?.textContent || '';
        const w = $('#wards option:checked')?.textContent || '';
        const p = $('#polling_units option:checked')?.textContent || '';

        let summary = `
                    <small> <b> State </b>: ${s.toUpperCase()}</small>
                    <small> <b> LGA </b>: ${l.toUpperCase()}</small>
                    <small> <b> Ward </b>: ${w.toUpperCase()}</small>
                    <small> <b> Polling Unit </b>: ${p.toUpperCase()}</small>
        `
        let t = ""
        let table_body = $('#table_body')
        request_handler({
                url: `api/elections.php?action=po_results&value=${value}`,
            })
            .then(r => {
                if (r.status && r.data.length > 0) {
                    r.data.forEach((d, i) => {
                        t += `<tr><th>${i+1}</th><td>${d.party}</td><td>${d.votes}</td></tr>`
                    })
                } else {
                    t = `<tr><td colspan="3" class='text-center'> -- NO DATA -- </td></tr>`
                    $('#brief').innerHTML = ''

                }
                table_body.innerHTML = t
                table.style.transform = 'scale(1)'
                $('#brief').innerHTML = summary
            })
            .catch(e => console.log(e))
    }
    // load_table(10)
</script>

</html>