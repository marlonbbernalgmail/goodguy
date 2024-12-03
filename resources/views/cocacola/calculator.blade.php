<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>File Upload</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css">
</head>
<body>
    <div class="container mt-5">
        <h1>Calculator</h1>
        <form action="{{ route('cocacola.calc') }}" method="POST">
            @csrf
            <div class="row mt-2">
                <div class="col-md-3">
                        <div class="form-group mt-2 row">
                            <label  class="col-sm-4 col-form-label">C8</label>
                            <div class="col-sm-8">
                            <input type="text" name="c8" value="{{$data['c8'][2]}}" class="form-control">
                            </div>
                        </div>
                        <div class="form-group mt-2 row">
                            <label  class="col-sm-4 col-form-label">S8</label>
                            <div class="col-sm-8">
                            <input type="text" name="s8" value="{{$data['s8'][2]}}" class="form-control">
                            </div>
                        </div>
                        <div class="form-group mt-2 row">
                            <label  class="col-sm-4 col-form-label">R8</label>
                            <div class="col-sm-8">
                            <input type="text" name="r8" value="{{$data['r8'][2]}}" class="form-control">
                            </div>
                        </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group mt-2 row">
                        <label  class="col-sm-4 col-form-label">Ck</label>
                        <div class="col-sm-8">
                        <input type="text" name="ck" value="{{$data['ck'][2]}}" class="form-control">
                        </div>
                    </div>
                    <div class="form-group mt-2 row">
                        <label  class="col-sm-4 col-form-label">Sk</label>
                        <div class="col-sm-8">
                        <input type="text" name="sk" value="{{$data['sk'][2]}}" class="form-control">
                        </div>
                    </div>
                    <div class="form-group mt-2 row">
                        <label  class="col-sm-4 col-form-label">Rk</label>
                        <div class="col-sm-8">
                        <input type="text" name="rk" value="{{$data['rk'][2]}}" class="form-control">
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group mt-2 row">
                        <label  class="col-sm-4 col-form-label">cxl</label>
                        <div class="col-sm-8">
                        <input type="text" name="cxl" value="{{$data['cxl'][2]}}" class="form-control">
                        </div>
                    </div>
                    <div class="form-group mt-2 row">
                        <label  class="col-sm-4 col-form-label">sxl</label>
                        <div class="col-sm-8">
                        <input type="text" name="sxl" value="{{$data['sxl'][2]}}" class="form-control">
                        </div>
                    </div>
                    <div class="form-group mt-2 row">
                        <label  class="col-sm-4 col-form-label">rxl</label>
                        <div class="col-sm-8">
                        <input type="text" name="rxl" value="{{$data['rxl'][2]}}" class="form-control">
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group mt-2 row">
                        <label  class="col-sm-4 col-form-label">CM</label>
                        <div class="col-sm-8">
                        <input type="text" name="cm" value="{{$data['cm'][2]}}" class="form-control">
                        </div>
                    </div>
                    <div class="form-group mt-2 row">
                        <label  class="col-sm-4 col-form-label">SM</label>
                        <div class="col-sm-8">
                        <input type="text" name="sm" value="{{$data['sm'][2]}}" class="form-control">
                        </div>
                    </div>
                    <div class="form-group mt-2 row">
                        <label  class="col-sm-4 col-form-label">RM</label>
                        <div class="col-sm-8">
                        <input type="text" name="rm" value="{{$data['rm'][2]}}" class="form-control">
                        </div>
                    </div>

                </div>                  
            </div>
            <div class="row mt-2">
                <div class="col-md-3">
                    <div class="form-check">
                        <input name="save" type="checkbox" class="form-check-input" >
                        <label  class="form-check-label" >Save and close</label>
                    </div>
                    <div class="form-group mt-2 row">
                        <div class="col-sm-8">
                        <button type="submit" class="btn btn-primary">Calculate</button>
                        </div>
                    </div>                   
                </div>
                <div class="col-md-3">
                    <div class="form-group mt-2 row">
                        <label  class="col-sm-4 col-form-label">Basyo 8oz</label>
                        <div class="col-sm-8">
                        <input type="text" name="b8" value="{{$data['b8'][2]}}" class="form-control">
                        </div>
                    </div>
                    <div class="form-group mt-2 row">
                        <label  class="col-sm-4 col-form-label">Basyo litro</label>
                        <div class="col-sm-8">
                        <input type="text" name="bl" value="{{$data['bl'][2]}}" class="form-control">
                        </div>
                    </div>                   
                </div>
                <div class="col-md-3">
                    <div class="form-group mt-2 row">
                        <label  class="col-sm-4 col-form-label">shell 8oz</label>
                        <div class="col-sm-8">
                        <input type="text" name="sh8" value="{{$data['sh8'][2]}}" class="form-control">
                        </div>
                    </div>
                    <div class="form-group mt-2 row">
                        <label  class="col-sm-4 col-form-label">shell litro</label>
                        <div class="col-sm-8">
                        <input type="text" name="shl" value="{{$data['shl'][2]}}" class="form-control">
                        </div>
                    </div>                   
                </div>                
            </div>
        </form>
    </div>
    <div class="container mt-5">
        <div class="row " style="background-color: #f8f9fa;">
            <div class="col-md-3">
                <p>c8 -> {{$data['c8'][2]}} X {{$data['c8'][0] + $data['c8'][1]}} = {{$data['c8'][2] * ($data['c8'][0] + $data['c8'][1])}}</p>
                <p>s8 -> {{$data['s8'][2]}} X {{$data['s8'][0] + $data['s8'][1]}} = {{$data['s8'][2] * ($data['s8'][0] + $data['s8'][1])}}</p>
                <p>r8 -> {{$data['r8'][2]}} X {{$data['r8'][0] + $data['r8'][1]}} = {{$data['r8'][2] * ($data['r8'][0] + $data['r8'][1])}}</p>
            </div>
            <div class="col-md-3">
                <p>ck -> {{$data['ck'][2]}} X {{$data['ck'][0] + $data['ck'][1]}} = {{$data['ck'][2] * ($data['ck'][0] + $data['ck'][1])}}</p>
                <p>sk -> {{$data['sk'][2]}} X {{$data['sk'][0] + $data['sk'][1]}} = {{$data['sk'][2] * ($data['sk'][0] + $data['sk'][1])}}</p>
                <p>rk -> {{$data['rk'][2]}} X {{$data['rk'][0] + $data['rk'][1]}} = {{$data['rk'][2] * ($data['rk'][0] + $data['rk'][1])}}</p>
            </div>
            <div class="col-md-3">
                <p>cxl -> {{$data['cxl'][2]}} X {{$data['cxl'][0] + $data['cxl'][1]}} = {{$data['cxl'][2] * ($data['cxl'][0] + $data['cxl'][1])}}</p>
                <p>sxl -> {{$data['sxl'][2]}} X {{$data['sxl'][0] + $data['sxl'][1]}} = {{$data['sxl'][2] * ($data['sxl'][0] + $data['sxl'][1])}}</p>
                <p>rxl -> {{$data['rxl'][2]}} X {{$data['rxl'][0] + $data['rxl'][1]}} = {{$data['rxl'][2] * ($data['rxl'][0] + $data['rxl'][1])}}</p>
            </div>
            <div class="col-md-3">
                <p>cm -> {{$data['cm'][2]}} X {{$data['cm'][0] + $data['cm'][1]}} = {{$data['cm'][2] * ($data['cm'][0] + $data['cm'][1])}}</p>
                <p>sm -> {{$data['sm'][2]}} X {{$data['sm'][0] + $data['sm'][1]}} = {{$data['sm'][2] * ($data['sm'][0] + $data['sm'][1])}}</p>
                <p>rm -> {{$data['rm'][2]}} X {{$data['rm'][0] + $data['rm'][1]}} = {{$data['rm'][2] * ($data['rm'][0] + $data['rm'][1])}}</p>
            </div>
        </div>
        <div class="row mt-4">
            <div class="col-md-3">
                <p>basyo 8oz -> {{$data['b8'][2]}} X {{$data['b8'][0] + $data['b8'][1]}} = {{$data['b8'][2] * ($data['b8'][0] + $data['b8'][1])}}</p>
                <p>basyo litro -> {{$data['bl'][2]}} X {{$data['bl'][0] + $data['bl'][1]}} = {{$data['bl'][2] * ($data['bl'][0] + $data['bl'][1])}}</p>
                <p>shell 8oz -> {{$data['sh8'][2]}} X {{$data['sh8'][0] + $data['sh8'][1]}} = {{$data['sh8'][2] * ($data['sh8'][0] + $data['sh8'][1])}}</p>
                <p>shell litro -> {{$data['shl'][2]}} X {{$data['shl'][0] + $data['shl'][1]}} = {{$data['shl'][2] * ($data['shl'][0] + $data['shl'][1])}}</p>
            </div>
            <div class="col-md-3">
                <p>Total Delivery: {{$total_delivery}}</p>
                <p>Total Basyo: {{$total_basyo}}</p>
                <p>Delivery - Basyo: {{$total_delivery - $total_basyo}}</p>
            </div>
        </div>
    </div>
</body>
</html>