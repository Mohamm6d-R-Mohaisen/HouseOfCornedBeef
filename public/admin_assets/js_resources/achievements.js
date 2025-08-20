

window.columns = [
    {data: 'id'},
    {data: 'year'},
    {data: 'title'},
    {data: 'created_at'},
    {data: 'operations'}
];
window.columnDefs = [
    {
        targets: 0,
        orderable: false,
        sorting:false
    },
    {
        targets: 1, // Image column
        orderable: false,
        sorting:false
    },
    {
        targets: -1, // Actions column
        orderable: false,
        sorting:false
    },
];