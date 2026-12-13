## 01. Make Connection

```
mysqli_connect('localhost', 'root', '', 'crud');

new mysqli('localhost', 'root', '', 'crud')
```
## 02. Hide Warning
```
error_reporting() + mysqli_connect_error()
```
## 03. Select Data From Table (query)
```
"SELECT * FROM data"
```

## 04. Excute Query
```
 mysqli_query($connection , $query)
```