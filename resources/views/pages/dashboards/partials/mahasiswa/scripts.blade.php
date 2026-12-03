    <script>
        const approvalChartEl = document.querySelector("#chart-approval-status");

        if (approvalChartEl && {{ (int) $total_mhs_pengajuan }} > 0) {
            const isDark = document.documentElement.getAttribute('data-bs-theme') === 'dark';
            const foreColor = isDark ? '#94a3b8' : '#64748b';

            const optionsApprovalStatus = {
                series: [{{ $total_mhs_approved }}, {{ $total_mhs_rejected }}, {{ $total_mhs_pending }}],
                labels: ["Disetujui", "Ditolak", "Pending"],
                colors: ["#10b981", "#ef4444", "#f59e0b"],
                chart: {
                    type: "donut",
                    width: "100%",
                    height: 270,
                    foreColor: foreColor,
                    fontFamily: 'inherit'
                },
                legend: {
                    position: "bottom",
                    horizontalAlign: "center",
                    fontSize: '11px',
                    labels: {
                        colors: foreColor
                    }
                },
                stroke: {
                    show: false
                },
                plotOptions: {
                    pie: {
                        donut: {
                            size: "66%",
                            labels: {
                                show: true,
                                value: {
                                    show: true,
                                    fontSize: '18px',
                                    fontWeight: 700,
                                    color: isDark ? '#f8fafc' : '#0f172a'
                                },
                                total: {
                                    show: true,
                                    label: 'Total',
                                    color: foreColor,
                                    formatter: function() {
                                        return {{ $total_mhs_pengajuan }};
                                    }
                                }
                            }
                        }
                    }
                },
                tooltip: {
                    theme: isDark ? 'dark' : 'light'
                },
                dataLabels: {
                    enabled: false
                },
                responsive: [{
                    breakpoint: 576,
                    options: {
                        chart: {
                            height: 240
                        }
                    }
                }]
            };

            const chartApprovalStatus = new ApexCharts(approvalChartEl, optionsApprovalStatus);
            chartApprovalStatus.render();
        }
    </script>