@extends('template.header')       
@section('content')    <!-- Page Content-->
<!-- Page-Title -->

<div class="row">
    <div class="col-sm-12">
        <div class="page-title-box">
            <div class="float-end">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">MONEV</a>
                    </li><!--end nav-item-->
                    <li class="breadcrumb-item active"><a href="#">Dashboard</a>
                    </li>
                </ol>
            </div>
            <h4 class="page-title"><i class="ti ti-dashboard"></i> Dashboard</h4>
        </div><!--end page-title-box-->
    </div><!--end col-->
</div>
<!-- end page title end breadcrumb -->


<!-- end page title end breadcrumb -->
<div class="row">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <div class="row align-items-center">
                    <div class="col">                      
                        <h4 class="card-title"><i class="ti ti-chart-bar"></i> Jumlah Kegiatan Per Komponen</h4>                      
                    </div><!--end col-->
                    
                </div>  <!--end row-->                                  
            </div><!--end card-header-->
            <div class="card-body">
                <div class="mb-4">
                    <div id="chart-jumlah-kegiatan" class="apex-charts"></div>
                </div> 
                <h6 class="text-blue">Tabel Jumlah Kegiatan</h6>    
                <div class="table-responsive browser_users">
                    <table class="table mb-0 table-bordered">
                        <thead class="thead-light">
                            <tr>
                                <th class="border-top-0">Komponen</th>
                                <th class="border-top-0">Jumlah</th>
                            </tr><!--end tr-->
                        </thead>
                        <tbody>
                            @foreach($chartKegiatan as $dt)
                            <tr>                                                        
                                <td><a href="javascript:void(0)" class="text-primary">Komp. {{$dt->komponen}}</a></td>
                                <td class="text-end">{{$dt->jumlah_kegiatan}}</td>
                            </tr>
                            @endforeach
                                                      
                        </tbody>
                    </table> <!--end table-->                                               
                </div>
            </div><!--end card-body--> 
        </div><!--end card--> 
    </div><!--end col-->

    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <div class="row align-items-center">
                    <div class="col">                      
                        <h4 class="card-title"><i class="ti ti-chart-bar"></i> Status Kegiatan Per Komponen</h4>                      
                    </div><!--end col-->
                    
                </div>  <!--end row-->                                  
            </div><!--end card-header-->
            <div class="card-body">
                <div class="mb-4">
                    <div id="chart-status-kegiatan" class="apex-charts"></div>
                </div>        
                 
                <h6 class="text-blue">Tabel Status Kegiatan</h6>    
                <div class="table-responsive browser_users">
                    <table class="table mb-0 table-bordered">
                        <thead class="thead-light">
                            <tr>
                                <th class="border-top-0">Komponen</th>
                                <th class="border-top-0">Total Kegiatan</th>
                                <th class="border-top-0">Belum Dimulai</th>
                                <th class="border-top-0">Mulai</th>
                                <th class="border-top-0">Selesai</th>
                            </tr><!--end tr-->
                        </thead>
                        <tbody>
                            @foreach($chartSisaKegiatan as $dt)
                            <tr>                                                        
                                <td><a href="javascript:void(0)" class="text-primary">Komp. {{$dt->komponen}}</a></td>
                                <td class="text-end">{{$dt->jumlah_kegiatan}}</td>
                                <td class="text-end">{{$dt->total_belum}}</td>
                                <td class="text-end">{{$dt->total_mulai}}</td>
                                <td class="text-end">{{$dt->total_selesai}}</td>
                            </tr>
                            @endforeach
                                                      
                        </tbody>
                    </table> <!--end table-->                                               
                </div>         
            </div><!--end card-body--> 
        </div><!--end card--> 
    </div><!--end col-->


    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <div class="row align-items-center">
                    <div class="col">                      
                        <h4 class="card-title"><i class="ti ti-chart-bar"></i> Alokasi Dana Per Komponen</h4>                      
                    </div><!--end col-->
                    
                </div>  <!--end row-->                                  
            </div><!--end card-header-->
            <div class="card-body">
                <div class="mb-4">
                    <div id="chart-alokasi-dana" class="apex-charts"></div>
                </div> 
                <h6 class="text-blue">Tabel Alokasi Dana Per Komponen</h6>    
                <div class="table-responsive browser_users">
                    <table class="table mb-0 table-bordered">
                        <thead class="thead-light">
                            <tr>
                                <th class="border-top-0">Komponen</th>
                                <th class="border-top-0">Alokasi Dana</th>
                            </tr><!--end tr-->
                        </thead>
                        <tbody>
                            @foreach($chartAlokasiDana as $dt)
                            <tr>                                                        
                                <td><a href="javascript:void(0)" class="text-primary">Komp. {{$dt->komponen}}</a></td>
                                <td class="text-end">Rp. {{number_format($dt->alokasi_dana,0,',','.')}}</td>
                            </tr>
                            @endforeach
                                                      
                        </tbody>
                    </table> <!--end table-->                                               
                </div>
            </div><!--end card-body--> 
        </div><!--end card--> 
    </div><!--end col-->

    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <div class="row align-items-center">
                    <div class="col">                      
                        <h4 class="card-title"><i class="ti ti-chart-bar"></i> Pencairan Dana Per Komponen</h4>                      
                    </div><!--end col-->
                    
                </div>  <!--end row-->                                  
            </div><!--end card-header-->
            <div class="card-body">
                <div class="mb-4">
                    <div id="chart-pencairan-dana" class="apex-charts"></div>
                </div> 
                <h6 class="text-blue">Tabel Pencairan Dana Per Komponen</h6>    
                <div class="table-responsive browser_users">
                    <table class="table mb-0 table-bordered">
                        <thead class="thead-light">
                            <tr>
                                <th class="border-top-0">Komponen</th>
                                <th class="border-top-0">Alokasi Dana</th>
                                <th class="border-top-0">Pencairan</th>
                                <th class="border-top-0">Sisa</th>
                            </tr><!--end tr-->
                        </thead>
                        <tbody>
                            @foreach($chartPencairanDana as $dt)
                            <tr>                                                        
                                <td><a href="javascript:void(0)" class="text-primary">Komp. {{$dt->komponen}}</a></td>
                                <td class="text-end">Rp. {{number_format($dt->alokasi_dana,0,',','.')}}</td>
                                <td class="text-end">Rp. {{number_format($dt->pencairan,0,',','.')}}</td>
                                <td class="text-end">Rp. {{number_format($dt->sisa,0,',','.')}}</td>
                            </tr>
                            @endforeach
                                                      
                        </tbody>
                    </table> <!--end table-->                                               
                </div>
            </div><!--end card-body--> 
        </div><!--end card--> 
    </div><!--end col-->

    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <div class="row align-items-center">
                    <div class="col">                      
                        <h4 class="card-title"><i class="ti ti-chart-bar"></i> Alokasi Dana Per PIU Komponen 1</h4>                      
                    </div><!--end col-->
                    
                </div>  <!--end row-->                                  
            </div><!--end card-header-->
            <div class="card-body">
                <div class="mb-4">
                    <div id="chart-pencairan-piu1" class="apex-charts"></div>
                </div> 
                <h6 class="text-blue">Tabel Alokasi Dana Per PIU Komponen 1</h6>    
                <div class="table-responsive browser_users">
                    <table class="table mb-0 table-bordered">
                        <thead class="thead-light">
                            <tr>
                                <th class="border-top-0">PIU</th>
                                <th class="border-top-0">Alokasi Dana</th>
                                <th class="border-top-0">Pencairan</th>
                                <th class="border-top-0">Sisa</th>
                            </tr><!--end tr-->
                        </thead>
                        <tbody>
                            @foreach($chartKomp1Alokasi as $dt)
                            <tr>                                                        
                                <td><a href="javascript:void(0)" class="text-primary">{{$dt->singkatan}}</a></td>
                                <td class="text-end">Rp. {{number_format($dt->alokasi_dana,0,',','.')}}</td>
                                <td class="text-end">Rp. {{number_format($dt->pencairan,0,',','.')}}</td>
                                <td class="text-end">
                                    @if($dt->sisa < 0)
                                    <span class="text-danger">Rp. ({{number_format($dt->sisa * -1,0,',','.')}})</span>
                                    @else
                                    Rp. {{number_format($dt->sisa,0,',','.')}}
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                                                      
                        </tbody>
                    </table> <!--end table-->                                               
                </div>
            </div><!--end card-body--> 
        </div><!--end card--> 
    </div><!--end col-->
    
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <div class="row align-items-center">
                    <div class="col">                      
                        <h4 class="card-title"><i class="ti ti-chart-bar"></i> Alokasi Dana Per PIU Komponen 2</h4>                      
                    </div><!--end col-->
                    
                </div>  <!--end row-->                                  
            </div><!--end card-header-->
            <div class="card-body">
                <div class="mb-4">
                    <div id="chart-pencairan-piu2" class="apex-charts"></div>
                </div> 
                
                <h6 class="text-blue">Tabel Alokasi Dana Per PIU Komponen 2</h6>    
                <div class="table-responsive browser_users">
                    <table class="table mb-0 table-bordered">
                        <thead class="thead-light">
                            <tr>
                                <th class="border-top-0">PIU</th>
                                <th class="border-top-0">Alokasi Dana</th>
                                <th class="border-top-0">Pencairan</th>
                                <th class="border-top-0">Sisa</th>
                            </tr><!--end tr-->
                        </thead>
                        <tbody>
                            @foreach($chartKomp2Alokasi as $dt)
                            <tr>                                                        
                                <td><a href="javascript:void(0)" class="text-primary">{{$dt->singkatan}}</a></td>
                                <td class="text-end">Rp. {{number_format($dt->alokasi_dana,0,',','.')}}</td>
                                <td class="text-end">Rp. {{number_format($dt->pencairan,0,',','.')}}</td><td class="text-end">
                                    @if($dt->sisa < 0)
                                    <span class="text-danger">Rp. ({{number_format($dt->sisa * -1,0,',','.')}})</span>
                                    @else
                                    Rp. {{number_format($dt->sisa,0,',','.')}}
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                                                      
                        </tbody>
                    </table> <!--end table-->                                               
                </div>
            </div><!--end card-body--> 
        </div><!--end card--> 
    </div><!--end col-->


    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <div class="row align-items-center">
                    <div class="col">                      
                        <h4 class="card-title"><i class="ti ti-chart-bar"></i> Alokasi Dana Per PIU Komponen 3</h4>                      
                    </div><!--end col-->
                    
                </div>  <!--end row-->                                  
            </div><!--end card-header-->
            <div class="card-body">
                <div class="mb-4">
                    <div id="chart-pencairan-piu3" class="apex-charts"></div>
                </div> 
                
                <h6 class="text-blue">Tabel Alokasi Dana Per PIU Komponen 3</h6>    
                <div class="table-responsive browser_users">
                    <table class="table mb-0 table-bordered">
                        <thead class="thead-light">
                            <tr>
                                <th class="border-top-0">PIU</th>
                                <th class="border-top-0">Alokasi Dana</th>
                                <th class="border-top-0">Pencairan</th>
                                <th class="border-top-0">Sisa</th>
                            </tr><!--end tr-->
                        </thead>
                        <tbody>
                            @foreach($chartKomp3Alokasi as $dt)
                            <tr>                                                        
                                <td><a href="javascript:void(0)" class="text-primary">{{$dt->singkatan}}</a></td>
                                <td class="text-end">Rp. {{number_format($dt->alokasi_dana,0,',','.')}}</td>
                                <td class="text-end">Rp. {{number_format($dt->pencairan,0,',','.')}}</td>
                                <td class="text-end">
                                    @if($dt->sisa < 0)
                                    <span class="text-danger">Rp. ({{number_format($dt->sisa * -1,0,',','.')}})</span>
                                    @else
                                    Rp. {{number_format($dt->sisa,0,',','.')}}
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                                                      
                        </tbody>
                    </table> <!--end table-->                                               
                </div>
            </div><!--end card-body--> 
        </div><!--end card--> 
    </div>
    
</div><!--end row-->




<script src="{{asset('assets')}}/plugins/apexcharts/apexcharts.min.js"></script>
<script src="{{asset('assets')}}/plugins/apexcharts/irregular-data-series.js"></script>
<script src="{{asset('assets')}}/plugins/apexcharts/ohlc.js"></script>
<script>
    
function numberWithCommas(x) {
  return x.toString().replace(/\B(?<!\.\d*)(?=(\d{3})+(?!\d))/g, ",");
}

var options = {
  chart: {
      height: 380,
      type: 'bar',
      toolbar: {
          show: true
      },
  },
  plotOptions: {
      bar: {
          dataLabels: {
              position: 'top', // top, center, bottom
          },
      }
  },
  dataLabels: {
      enabled: true,
      formatter: function (val) {
          return val+' Kegiatan';
      },
      offsetY: -20,
      style: {
          fontSize: '12px',
          colors: ["#304758"]
      }
  },
  colors: ["rgba(42, 118, 244, 0.7)"],
  series: [{
      name: 'Total Kegiatan',
      data: [
                @foreach($chartKegiatan as $dt)
                {{$dt->jumlah_kegiatan}},
                @endforeach           
            ]
  }],
  xaxis: {
      categories: [
                    @foreach($chartKegiatan as $dt)
                    "Komponen {{$dt->komponen}}",
                    @endforeach           
                ],
      position: 'bottom',
      labels: {
          offsetY: 0,

      },
      axisBorder: {
          show: false,
          color: '#28365f',
      },
      axisTicks: {
          show: false,
          color: '#28365f',
      },
      crosshairs: {
          fill: {
              type: 'gradient',
              gradient: {
                  colorFrom: '#D8E3F0',
                  colorTo: '#BED1E6',
                  stops: [0, 100],
                  opacityFrom: 0.4,
                  opacityTo: 0.5,
              }
          }
      },
      tooltip: {
          enabled: false,
          offsetY: -35,

      }
  },
  fill: {
      gradient: {
          enabled: true,
          shade: 'light',
          type: "horizontal",
          shadeIntensity: 0.25,
          gradientToColors: undefined,
          inverseColors: true,
          opacityFrom: 1,
          opacityTo: 1,
          stops: [50, 0, 100, 100]
      },
  },
  yaxis: {
      axisBorder: {
          show: false
      },
      axisTicks: {
          show: false,
      },
      labels: {
          show: true,
          formatter: function (val) {
              return val;
          }
      }

  },
  
  grid: {
      row: {
          colors: ['transparent', 'transparent'], // takes an array which will be repeated on columns
          opacity: 0.2
      },
      borderColor: '#f1f3fa'
  }
}
new ApexCharts(document.querySelector("#chart-jumlah-kegiatan"), options).render();

var options = {
  chart: {
      height: 396,
      type: 'bar',
      toolbar: {
          show: true
      },
  },
  plotOptions: {
      bar: {
          dataLabels: {
              position: 'top', // top, center, bottom
          },
      },
      
  },
  dataLabels: {
      enabled: true,
      offsetY: -20,
      
  },
  stroke: {
      show: true,
      width: 2,
      colors: ['transparent']
  },
  colors: ["rgba(42, 118, 244, 0.7)", 'rgba(255, 159, 67, 0.7)', "rgba(34, 183, 131, 0.7)"],
  series: [
        {
            name: 'Belum Dimulai',
            data: [
                @foreach($chartSisaKegiatan as $dt)
                    {{$dt->total_belum}},                
                @endforeach 
            ]
        }, 
        {
            name: 'Mulai',
            data: [
               
                @foreach($chartSisaKegiatan as $dt)
                    {{$dt->total_mulai}},                
                @endforeach 
            ]
        }, 
        {
            name: 'Selesai',
            data: [
                @foreach($chartSisaKegiatan as $dt)
                    {{$dt->total_selesai}},                
                @endforeach 
            ]
        }
  ],
  xaxis: {
      categories: [
                @foreach($chartSisaKegiatan as $dt)
                    "Komponen {{$dt->komponen}}",                
                @endforeach 
      ],
      axisBorder: {
          show: true,
          color: '#bec7e0',
        },  
        axisTicks: {
          show: true,
          color: '#bec7e0',
      },    
  },
  legend: {
      offsetY: 6,
  },
  yaxis: {
      labels: {
          show: true,
          formatter: function (val) {
              return val;
          }
     }
  },
  fill: {
      opacity: 1

  },
  // legend: {
  //     floating: true
  // },
  grid: {
      row: {
          colors: ['transparent', 'transparent'], // takes an array which will be repeated on columns
          opacity: 0.2
      },
      borderColor: '#f1f3fa'
  },
  tooltip: {
      y: {
          formatter: function (val) {
            return val+' Kegiatan';
          }
      }
  }
}
new ApexCharts(document.querySelector("#chart-status-kegiatan"), options).render();

var options = {
  chart: {
      height: 380,
      type: 'bar',
      toolbar: {
          show: true
      },
  },
  plotOptions: {
      bar: {
          dataLabels: {
              position: 'top', // top, center, bottom
          },
      }
  },
  dataLabels: {
      enabled: true,
      formatter: function (val) {
              return `Rp. ${numberWithCommas(val)}`;
      },
      offsetY: -20,
      style: {
          fontSize: '12px',
          colors: ["#304758"]
      }
  },
  series: [{
      name: 'Total Alokasi Dana',
      data: [
                @foreach($chartAlokasiDana as $dt)
                {{$dt->alokasi_dana}},
                @endforeach           
            ]
  }],
  xaxis: {
      categories: [
                    @foreach($chartAlokasiDana as $dt)
                    "Komponen {{$dt->komponen}}",
                    @endforeach           
                ],
      position: 'bottom',
      labels: {
          offsetY: 0,

      },
      axisBorder: {
          show: false,
          color: '#28365f',
      },
      axisTicks: {
          show: false,
          color: '#28365f',
      },
      crosshairs: {
          fill: {
              type: 'gradient',
              gradient: {
                  colorFrom: '#D8E3F0',
                  colorTo: '#BED1E6',
                  stops: [0, 100],
                  opacityFrom: 0.4,
                  opacityTo: 0.5,
              }
          }
      },
      tooltip: {
          enabled: false,
          offsetY: -35,

      }
  },
  fill: {
      gradient: {
          enabled: true,
          shade: 'light',
          type: "horizontal",
          shadeIntensity: 0.25,
          gradientToColors: undefined,
          inverseColors: true,
          opacityFrom: 1,
          opacityTo: 1,
          stops: [50, 0, 100, 100]
      },
      colors: ['rgba(255, 159, 67, 0.7)'],
  },
  yaxis: {
      axisBorder: {
          show: false
      },
      axisTicks: {
          show: false,
      },
      labels: {
          show: true,
          formatter: function (val) {
              return `Rp. ${numberWithCommas(val)}`;
          }
      }

  },
  grid: {
      row: {
          colors: ['#afb7d21a', 'transparent'], // takes an array which will be repeated on columns
          opacity: 0.2
      },
      borderColor: '#f1f3fa'
  }
}
new ApexCharts(document.querySelector("#chart-alokasi-dana"), options).render();

var options = {
  chart: {
      height: 396,
      type: 'bar',
      toolbar: {
          show: true
      },
  },
  plotOptions: {
      bar: {
          horizontal: false,
          endingShape: 'rounded',
          columnWidth: '80%',
      },
  },
  dataLabels: {
      enabled: false
  },
  stroke: {
      show: true,
      width: 2,
      colors: ['transparent']
  },
  colors: ["rgba(42, 118, 244, 0.7)", 'rgba(255, 159, 67, 0.7)', "rgba(34, 183, 131, 0.7)"],
  series: [
        {
            name: 'Alokasi',
            data: [
                @foreach($chartPencairanDana as $dt)
                    {{$dt->alokasi_dana}},                
                @endforeach 
            ]
        }, 
        {
            name: 'Pencairan',
            data: [
               
                @foreach($chartPencairanDana as $dt)
                    {{$dt->pencairan}},                
                @endforeach 
            ]
        }, 
        {
            name: 'Sisa',
            data: [
                @foreach($chartPencairanDana as $dt)
                    {{$dt->sisa}},                
                @endforeach 
            ]
        }
  ],
  xaxis: {
      categories: [
                @foreach($chartPencairanDana as $dt)
                    "Komponen {{$dt->komponen}}",                
                @endforeach 
      ],
      axisBorder: {
          show: true,
          color: '#bec7e0',
        },  
        axisTicks: {
          show: true,
          color: '#bec7e0',
      },    
  },
  legend: {
      offsetY: 6,
  },
  yaxis: {
      labels: {
          show: true,
          formatter: function (val) {
              return `Rp. ${numberWithCommas(val)}`;
          }
     }
  },
  fill: {
      opacity: 1

  },
  // legend: {
  //     floating: true
  // },
  grid: {
      row: {
          colors: ['transparent', 'transparent'], // takes an array which will be repeated on columns
          opacity: 0.2
      },
      borderColor: '#f1f3fa'
  },
  tooltip: {
      y: {
          formatter: function (val) {
            return `Rp. ${numberWithCommas(val)}`;
          }
      }
  }
}
new ApexCharts(document.querySelector("#chart-pencairan-dana"), options).render();

var options = {
  chart: {
      height: 396,
      type: 'bar',
      toolbar: {
          show: true
      },
  },
  plotOptions: {
      bar: {
          horizontal: false,
          endingShape: 'rounded',
          columnWidth: '80%',
      },
  },
  dataLabels: {
      enabled: false
  },
  stroke: {
      show: true,
      width: 2,
      colors: ['transparent']
  },
  colors: ["rgba(42, 118, 244, 0.7)", 'rgba(255, 159, 67, 0.7)', "rgba(34, 183, 131, 0.7)"],
  series: [
        {
            name: 'Alokasi',
            data: [
                @foreach($chartKomp1Alokasi as $dt)
                    {{$dt->alokasi_dana}},                
                @endforeach 
            ]
        }, 
        {
            name: 'Pencairan',
            data: [
               
                @foreach($chartKomp1Alokasi as $dt)
                    {{$dt->pencairan}},                
                @endforeach 
            ]
        }, 
        {
            name: 'Sisa',
            data: [
                @foreach($chartKomp1Alokasi as $dt)
                    {{$dt->sisa}},                
                @endforeach 
            ]
        }
  ],
  xaxis: {
      categories: [
                @foreach($chartKomp1Alokasi as $dt)
                    "{{$dt->singkatan}}",                
                @endforeach 
      ],
      axisBorder: {
          show: true,
          color: '#bec7e0',
        },  
        axisTicks: {
          show: true,
          color: '#bec7e0',
      },    
  },
  legend: {
      offsetY: 6,
  },
  yaxis: {
      labels: {
          show: true,
          formatter: function (val) {
              return `Rp. ${numberWithCommas(val)}`;
          }
     }
  },
  fill: {
      opacity: 1

  },
  // legend: {
  //     floating: true
  // },
  grid: {
      row: {
          colors: ['transparent', 'transparent'], // takes an array which will be repeated on columns
          opacity: 0.2
      },
      borderColor: '#f1f3fa'
  },
  tooltip: {
      y: {
          formatter: function (val) {
            return `Rp. ${numberWithCommas(val)}`;
          }
      }
  }
}
new ApexCharts(document.querySelector("#chart-pencairan-piu1"), options).render();

var options = {
  chart: {
      height: 396,
      type: 'bar',
      toolbar: {
          show: true
      },
  },
  plotOptions: {
      bar: {
          horizontal: false,
          endingShape: 'rounded',
          columnWidth: '80%',
      },
  },
  dataLabels: {
      enabled: false
  },
  stroke: {
      show: true,
      width: 2,
      colors: ['transparent']
  },
  colors: ["rgba(42, 118, 244, 0.7)", 'rgba(255, 159, 67, 0.7)', "rgba(34, 183, 131, 0.7)"],
  series: [
        {
            name: 'Alokasi',
            data: [
                @foreach($chartKomp2Alokasi as $dt)
                    {{$dt->alokasi_dana}},                
                @endforeach 
            ]
        }, 
        {
            name: 'Pencairan',
            data: [
               
                @foreach($chartKomp2Alokasi as $dt)
                    {{$dt->pencairan}},                
                @endforeach 
            ]
        }, 
        {
            name: 'Sisa',
            data: [
                @foreach($chartKomp2Alokasi as $dt)
                    {{$dt->sisa}},                
                @endforeach 
            ]
        }
  ],
  xaxis: {
      categories: [
                @foreach($chartKomp2Alokasi as $dt)
                    "{{$dt->singkatan}}",                
                @endforeach 
      ],
      axisBorder: {
          show: true,
          color: '#bec7e0',
        },  
        axisTicks: {
          show: true,
          color: '#bec7e0',
      },    
  },
  legend: {
      offsetY: 6,
  },
  yaxis: {
      labels: {
          show: true,
          formatter: function (val) {
              return `Rp. ${numberWithCommas(val)}`;
          }
     }
  },
  fill: {
      opacity: 1

  },
  // legend: {
  //     floating: true
  // },
  grid: {
      row: {
          colors: ['transparent', 'transparent'], // takes an array which will be repeated on columns
          opacity: 0.2
      },
      borderColor: '#f1f3fa'
  },
  tooltip: {
      y: {
          formatter: function (val) {
            return `Rp. ${numberWithCommas(val)}`;
          }
      }
  }
}
new ApexCharts(document.querySelector("#chart-pencairan-piu2"), options).render();

var options = {
  chart: {
      height: 396,
      type: 'bar',
      toolbar: {
          show: true
      },
  },
  plotOptions: {
      bar: {
          horizontal: false,
          endingShape: 'rounded',
          columnWidth: '80%',
      },
  },
  dataLabels: {
      enabled: false
  },
  stroke: {
      show: true,
      width: 2,
      colors: ['transparent']
  },
  colors: ["rgba(42, 118, 244, 0.7)", 'rgba(255, 159, 67, 0.7)', "rgba(34, 183, 131, 0.7)"],
  series: [
        {
            name: 'Alokasi',
            data: [
                @foreach($chartKomp3Alokasi as $dt)
                    {{$dt->alokasi_dana}},                
                @endforeach 
            ]
        }, 
        {
            name: 'Pencairan',
            data: [
               
                @foreach($chartKomp3Alokasi as $dt)
                    {{$dt->pencairan}},                
                @endforeach 
            ]
        }, 
        {
            name: 'Sisa',
            data: [
                @foreach($chartKomp3Alokasi as $dt)
                    {{$dt->sisa}},                
                @endforeach 
            ]
        }
  ],
  xaxis: {
      categories: [
                @foreach($chartKomp3Alokasi as $dt)
                    "{{$dt->singkatan}}",                
                @endforeach 
      ],
      axisBorder: {
          show: true,
          color: '#bec7e0',
        },  
        axisTicks: {
          show: true,
          color: '#bec7e0',
      },    
  },
  legend: {
      offsetY: 6,
  },
  yaxis: {
      labels: {
          show: true,
          formatter: function (val) {
              return `Rp. ${numberWithCommas(val)}`;
          }
     }
  },
  fill: {
      opacity: 1

  },
  // legend: {
  //     floating: true
  // },
  grid: {
      row: {
          colors: ['transparent', 'transparent'], // takes an array which will be repeated on columns
          opacity: 0.2
      },
      borderColor: '#f1f3fa'
  },
  tooltip: {
      y: {
          formatter: function (val) {
            return `Rp. ${numberWithCommas(val)}`;
          }
      }
  }
}
new ApexCharts(document.querySelector("#chart-pencairan-piu3"), options).render();

</script>
@endsection