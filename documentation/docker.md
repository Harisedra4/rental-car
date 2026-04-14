                  
``` bash
  docker exec -i crm_idrive_db mysql -u root --password=root -e "DROP DATABASE IF EXISTS crm; CREATE DATABASE crm;" && \
  docker exec -i crm_idrive_db mysql -u root --password=root crm < "/Users/artfatal/Dev/RentalCars/db/idrive_crm_preprod 2.sql"   
```