<style type="text/css">
    .table {
  font-family: arial, sans-serif;
  border-collapse: collapse;
  /* overflow-x: scroll; overflow-y: hidden; */
    width: 100px;
  /*  overflow-x: scroll; */
	 
 /* word-break:break-all; word-wrap:break-word; table-layout:fixed;  */
}

.th {
  width: 126px;
  height: 70px;
  padding: 0px 16px;
  text-align: left;
  background-color: #fafafa;
}

.td {
  overflow: hidden;
  text-align: center; 
}

.table_wrapper {position: relative;}
.table_scroll { height: 73vh; overflow: auto; } 
.table_wrapper table {width:100%;}
.table_wrapper table thead th .text {
  position: absolute;
  z-index: 2;  
}

.tableFixHead thead tr.row1 th, thead tr.row1 td {   
  position: sticky; top: 60px;} 
.tableFixHead thead tr.row2 th, thead tr.row2 td {
  position: sticky; top: 91.5px;}
.tableFixHead thead tr.row3 th, thead tr.row3 td {
  position: sticky; top: 124px;}
.tableFixHead thead tr.row4 th, thead tr.row4 td {
  position: sticky; top: 124px; }



/* .tableFixHead thead th {   
  position: sticky; top: 60; z-index: 1; max-width:100px;
} */


@media only screen and (min-width: 1440px) {
  .table_scroll {
    height: 77vh;
    overflow: auto;
  } 
}
</style>


<style type="text/css">
    .table {
          font-family: arial, sans-serif;
  border-collapse: collapse;
}

.th {
  width: 126px;
  height: 56px;
  padding: 0px 16px;
  text-align: left;
  background-color: #fafafa;
}

.td {
  overflow: hidden;
  text-align: center; 
}

.table_wrapper2 {
  position: relative;
}
.table_scroll2 {
  height: 100vh;
  overflow: auto;
}
.table_wrapper2 table {
  width: 100%;
}

.table_wrapper2 table thead th .text {
  position: absolute;
  z-index: 2;  
}
.tableFixHead2
{ 
  overflow: auto; height: 63vh; 
}
.tableFixHead2 thead th 
{ 
  position: sticky; top: 0; z-index: 1;   
}


@media only screen and (min-width: 1440px) {
  .table_scroll2 {
    height: 100vh;
    overflow: auto;
  }
}
</style>