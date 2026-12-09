<html>

<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
    <title>
        Estimate create
    </title>
</head>

<body>

    <div class="p-3">
        <div class="container">
            @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show">

                {{ session('error') }}

                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>

            </div>
            @endif
            <form action="{{ route('estimates.store') }}" method="POST">
                @csrf
                <input type="hidden" name="lead_id" value="{{ $lead->id ?? '' }}">

                @include('estimates.partials.company-selector')

                <div id="estimateFormBody">
                <h4>Customer Details</h4>
                <div class="mb-3">
                    <input type="checkbox" name="re_estimate" value="1" style="height:1.2em;width:1.2em;">&nbsp;&nbsp;<label for="Re-estimate" style="font-size:1.3em;">Re-estimate</label>
                    <br>
                </div>

                <input type="text" name="customer_name" class="form-control" value="{{ old('customer_name', $lead->Name ?? '') }}" required>

                <input type="text" name="address_line1" class="form-control mt-2" placeholder="Address Line 1" required>

                <input type="text" name="address_line2" class="form-control mt-2" placeholder="Address Line 2">

                <input type="text" name="mobile" class="form-control mt-2" onpaste="return false;" id="mobile" value="{{$lead->Mobile ?? ''}}">

                <hr>

                <h4>Description</h4>
                <textarea name="description" class="form-control" rows="4" required>
                        Supply and fixing of HI TENSILE CSC BRAND TENSILE 750GSM...
                </textarea>

                <hr>

                <h4>Estimate Items</h4>

                <table class="table">
                    <thead>
                        <tr>
                            <th>Location</th>
                            <th>Area</th>
                            <th>Unit</th>
                            <th>Rate </th>
                            <th>Value (Rs)</th>
                        </tr>
                    </thead>

                    <tbody id="items">
                        <tr>
                            <td><input name="location[]" class="form-control" required></td>
                            <td><input name="area[]" class="form-control" required></td>
                            <td>
                                <select name="unit[]" class="form-select" required>
                                    <option value="">Select</option>
                                    <option value="KG">KG</option>
                                    <option value="TON">TON</option>
                                    <option value="SQ FT">SQ FT</option>
                                    <option value="SQ M">SQ M</option>
                                    <option value="R.FT">R.FT</option>
                                    <option value="NOS">NOS</option>
                                    <option value="JOB">JOB</option>
                                    <option value="SET">SET</option>
                                    <option value="LOT">LOT</option>
                                    <option value="LS">LS</option>
                                    <option value="R.Mtr">R.Mtr</option>
                                </select>
                            </td>
                            <td><input name="rate[]" class="form-control rate" required></td>
                            <td><input name="value[]" class="form-control value" readonly></td>
                        </tr>
                    </tbody>
                </table>

                <button type="button" onclick="addRow()" class="btn btn-sm btn-secondary">+ Add Row</button>

                <hr>
                <div class="col-md-3">

                    <label>
                        Discount
                    </label>

                    <input type="number" name="discount" id="discount" class="form-control" min="0" step="1" value="{{ old('discount') }}">

                </div>

                <h4>Calculation</h4>

                <div class="row">

                    <div class="col-md-3">
                        <label>GST %</label>
                        <input type="number" name="gst_percent" value="18" class="form-control">
                    </div>

                    <div class="col-md-3">
                        <label>Transportation Charges</label>
                        <input type="number" name="transport_charges" id="transport_charges" value="0" class="form-control">
                    </div>
                </div>

                <div class="mt-3">

                    <label class="form-label fw-bold">
                        Additional Notes
                    </label>

                    <div id="additionalNotes">

                        <div class="row mb-2 additional-note">

                            <div class="col-md-10">
                                <input type="text" name="additional_notes[]" class="form-control" placeholder="Enter additional note">
                            </div>

                            <div class="col-md-2">

                                <button type="button" class="btn btn-danger removeNote">
                                    <i class="bi bi-trash">Delete</i>
                                </button>

                            </div>

                        </div>

                    </div>

                    <button type="button" class="btn btn-success btn-sm" id="addNote">

                        <i class="bi bi-plus-circle"></i>
                        Add Note

                    </button>

                </div>

                <div class="alert alert-info mt-3">
                    <h6>Subtotal : ₹ <span id="subtotal">0.00</span></h6>
                    <h6>GST Amount : ₹ <span id="gstamount">0.00</span></h6>
                    <h5>Grand Total : ₹ <span id="grandtotal">0.00</span></h5>
                </div>

                <hr>

                <button type="submit" class="btn btn-primary">Generate Estimate</button>
                </div>
            </form>

            <script>
                function calculateRow(row) {

                    let area = parseFloat(row.querySelector('.area').value) || 0;
                    let rate = parseFloat(row.querySelector('.rate').value) || 0;

                    let value = area * rate;

                    row.querySelector('.value').value = value.toFixed(2);

                    calculateGrandTotal();
                }

                function calculateGrandTotal() {

                    let subtotal = 0;

                    document.querySelectorAll('.value').forEach(input => {

                        subtotal += parseFloat(input.value) || 0;

                    });


                    let discount =
                        parseFloat(
                            document.getElementById('discount').value
                        ) || 0;


                    let transportCharges =
                        parseFloat(
                            document.getElementById('transport_charges').value
                        ) || 0;


                    // Prevent discount from exceeding subtotal
                    if (discount > subtotal) {
                        discount = subtotal;

                    }


                    // Amount after discount
                    let discountedAmount =
                        subtotal - discount;


                    // Add transportation
                    let taxableAmount =
                        discountedAmount + transportCharges;


                    let gstPercent =
                        parseFloat(
                            document.querySelector('[name="gst_percent"]').value
                        ) || 0;


                    // GST after discount
                    let gstAmount =
                        taxableAmount * gstPercent / 100;


                    let grandTotal =
                        taxableAmount + gstAmount;


                    document.getElementById('subtotal').innerText =
                        subtotal.toFixed(2);

                    const discEl = document.getElementById('discountAmount');
                    if (discEl) {
                        discEl.innerText = discount.toFixed(2);
                    }

                    document.getElementById('gstamount').innerText =
                        gstAmount.toFixed(2);

                    document.getElementById('grandtotal').innerText =
                        grandTotal.toFixed(2);
                }
                document.addEventListener('input', function(e) {

                    if (
                        e.target.classList.contains('area') ||
                        e.target.classList.contains('rate')
                    ) {
                        calculateRow(e.target.closest('tr'));
                    }

                    if (
                        e.target.name == 'gst_percent' ||
                        e.target.id == 'transport_charges' ||
                        e.target.id == 'discount'
                    ) {
                        calculateGrandTotal();
                    }

                });

                function addRow() {

                    document.getElementById('items').insertAdjacentHTML('beforeend', `
        <tr>
            <td><input name="location[]" class="form-control"></td>
            <td><input name="area[]" class="form-control area"></td>
            <td>
        <select name="unit[]" class="form-select" required>
            <option value="">Select</option>
            <option value="KG">KG</option>
            <option value="TON">TON</option>
            <option value="SQ FT">SQ FT</option>
            <option value="SQ M">SQ M</option>
            <option value="R.FT">R.FT</option>
            <option value="NOS">NOS</option>
            <option value="JOB">JOB</option>
            <option value="SET">SET</option>
            <option value="LOT">LOT</option>
            <option value="LS">LS</option>
            <option value="R.Mtr">R.Mtr</option>
        </select>
    </td>
            <td><input name="rate[]" class="form-control rate"></td>
            <td><input name="value[]" class="form-control value" readonly></td>
        </tr>
    `);
                }

            </script>
            <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p" crossorigin="anonymous">
            </script>
        </div>
    </div>
</body>
<script>
    // ==========================================
    // ADD ADDITIONAL NOTE
    // ==========================================

    document.addEventListener('click', function(e) {

        if (e.target.closest('#addNote')) {

            let html = `
                <div class="row mb-2 additional-note">

                    <div class="col-md-10">
                        <input type="text"
                               name="additional_notes[]"
                               class="form-control"
                               placeholder="Enter additional note">
                    </div>

                    <div class="col-md-2">

                        <button type="button"
                                class="btn btn-danger removeNote">

                            <i class="bi bi-trash">Delete</i>

                        </button>

                    </div>

                </div>
            `;

            document
                .getElementById('additionalNotes')
                .insertAdjacentHTML('beforeend', html);
        }


        // ==========================================
        // REMOVE ADDITIONAL NOTE
        // ==========================================

        if (e.target.closest('.removeNote')) {

            e.target
                .closest('.additional-note')
                .remove();

        }

    });

</script>
</html>
