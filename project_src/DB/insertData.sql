-- -----------------------------------------------------
-- Insert Data into user Table
-- -----------------------------------------------------

INSERT INTO  `user` (`username`, `first_name`,`last_name`, `mail`, `password`,`role`) VALUES
('admin'		   , 'Admin'	  , 'System'	  , 'admin@praxis.devbox'		      , '$2y$10$K4EZP9Zucv8MgdtuiWEz1e8GoPACZjb1iB0gIfHAW6kSvpBdr.1Li', 'DOCTOR'),
('herr.jungbrunnen', 'Herr'		  , 'jungbrunnen' , 'herr.jungbrunnen@praxis.devbox' , '$2y$10$K4EZP9Zucv8MgdtuiWEz1e8GoPACZjb1iB0gIfHAW6kSvpBdr.1Li', 'DOCTOR'),
('frau.jungbrunnen', 'Frau'		  , 'jungbrunnen' , 'frau.jungbrunnen@praxis.devbox' , '$2y$10$K4EZP9Zucv8MgdtuiWEz1e8GoPACZjb1iB0gIfHAW6kSvpBdr.1Li', 'DOCTOR'),
('patient1'		   , 'Patient'	  , '1'			  , 'patient1@praxis.devbox'  	  	  , '$2y$10$K4EZP9Zucv8MgdtuiWEz1e8GoPACZjb1iB0gIfHAW6kSvpBdr.1Li', 'PATIENT'),
('patient2'		   , 'Patient'	  , '2'			  , 'patient2@praxis.devbox'  	  	  , '$2y$10$K4EZP9Zucv8MgdtuiWEz1e8GoPACZjb1iB0gIfHAW6kSvpBdr.1Li', 'PATIENT'),
('assistent1'	   , 'Assistent'  , '1'			  , 'assistent1@praxis.devbox'   	  , '$2y$10$K4EZP9Zucv8MgdtuiWEz1e8GoPACZjb1iB0gIfHAW6kSvpBdr.1Li', 'ASSISTENT')
;


-- -----------------------------------------------------
-- Insert Data Adress Table
-- -----------------------------------------------------
INSERT INTO `adress` (`street`, `house_number`, `postcode`, `city`, `user_id`) VALUES
('Univeristätstraße', '109', '11077', 'Berlin'		, '1'),
('Postdamerstraße'	, '3'  , '49023', 'Köln'  		, '4'),
('Ulmerstraße'		, '10' , '89077', 'Ulm'	  		, '2'),
('Berlinerstraße'	, '18' , '89077', 'Ulm'   		, '3'),
('Königstraße'		, '67' , '89000', 'Stuttgart'   , '5'),
('Kölnerstraße'		, '10' , '82000', 'Brandenburg' , '6')
;


-- -----------------------------------------------------
-- Insert Data into Patient Table
-- -----------------------------------------------------
INSERT INTO `patient` (`birthday`, `height`, `weight`, `bloodpressure_systolic`, `bloodpressure_diastolic`, `puls`, `user_id`) VALUES
('1990.01.01', '180', '64', '110', '75', '100', '4'),
('1995.12.21', '180', '80', '110', '80', '110', '5')
;


-- -----------------------------------------------------
-- Insert Data into Entry Table
-- -----------------------------------------------------
INSERT INTO `entry` (`entry_id`,`date`, `weight`, `bloodpressure_systolic`, `bloodpressure_diastolic`, `puls`, `bmi`, `status`, `patient_user_id`) VALUES
('1', '2021.05.18'   , '64'  , '102', '65', '110', '1.6', 'Mittelmäßig', '4'),
('2', '2021.05.20'	 , '64'  , '102', '70', '130', '1.6', 'Mittelmäßig', '4'),
('3', '2021.05.10'	 , '64'  , '102', '70', '130', '1.6', 'Mittelmäßig', '5'),
('4', '2021.05.11'	 , '64'  , '102', '70', '130', '1.6', 'Mittelmäßig', '5'),
('5', '2021.05.12'	 , '64'  , '102', '70', '130', '1.6', 'Mittelmäßig', '5')
;


-- Test For Users ---
SELECT * FROM user;

-- Test For Patients ---
SELECT * FROM patient;

-- Test For Patients ---
SELECT * FROM adress;

-- Test For Entries ---
SELECT * FROM entry;
