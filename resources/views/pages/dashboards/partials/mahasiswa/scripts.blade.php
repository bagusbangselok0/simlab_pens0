    <script>
        let optionsApprovalStatus = {
            series: [{{ $total_mhs_approved }}, {{ $total_mhs_rejected }}, {{ $total_mhs_pending }}],
            labels: ["Disetujui", "Ditolak", "Pending"],
            colors: ["#10b981", "#ef4444", "#f59e0b"],
            chart: {
                type: "donut",
                width: "100%",
                height: 280,
                fontFamily: 'inherit'
            },
            legend: {
                position: "bottom",
                horizontalAlign: "center"
            },
            stroke: {
                show: false
            },
            plotOptions: {
                pie: {
                    donut: {
                        size: "65%",
                        labels: {
                            show: true,
                            total: {
                                show: true,
                                label: 'Total',
                                formatter: function(w) {
                                    return {{ $total_mhs_pengajuan }};
                                }
                            }
                        }
                    },
                },
            },
            dataLabels: {
                enabled: false
            }
        };

        let chartApprovalStatus = new ApexCharts(
            document.querySelector("#chart-approval-status"),
            optionsApprovalStatus
        );
        chartApprovalStatus.render();
    </script>
