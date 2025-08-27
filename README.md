Universal Travel Data Aggregator
=================================== 
# Requirements
PHP 7.4 or higher.
Internet connection to access the external APIs.

# How to Run in Browser
Download and install XAMPP.
Open the XAMPP Control Panel.
Start the Apache server by clicking the Start button.
Download and place the script in htdocs\universal_travel_data_aggregator 
Open your web browser.
Enter the following url:  http://localhost/universal_travel_data_aggregator
Press Enter

# You will see the output
API fetch information
Total records processed
JSON data output

# Data Source APIs:
API A:  https://jsonplaceholder.typicode.com/users 
API B:  https://rickandmortyapi.com/api/character 

# Project Structure
01. Data Fetching & Error Handling
    API A Travel Guides: jsonplaceholder users.
    API B Adventure Tourists: rickandmortyapi character.  

02. Data Normalization  
    Converts both APIs into a common schema (id, name, type, status, gender, location, contact, company, image, url and origin)  

03. Aggregate Data 
    Combines normalized data into a single dataset.  

04. Output Result
    Log messages for success or failure.  
    Final aggregated data in JSON format.  