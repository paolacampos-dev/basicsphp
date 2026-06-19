<!--  
Session allow developers to store and manage user-specific data on the server that persist trough HTTP request as logins
The $_SESSION super global is used to store session data
In order to use sessions, the function session_start() must be call_user_method

Database (DB) is a way to organize data wich allows us to collect, store or manage it.
Types of database are:
    - a relational DB as MySQL 
    - NoSQL (non-relational DB) as MongoDBor

SQL (Struct Query Lang) is use to make queries to a relational DB (stores data in tables which can be related)

PDO (PHP Data Objects):
=> is a built-in extension that gives us an abstraction layer to connect and query our SQL DB
We can switch DB as from MySQL to Postgres and only change a few options
Makes our app secure as it uses "prepared statements"

There are different types of sowftware to directly manage your DB. 
MySQL has a CLI, but we can also use GUI programs as MySQL Workbench, PHPMyAdmin, Navicat...
-->