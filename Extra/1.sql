ALTER TABLE `bill_register`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `work_order_no` (`wo_no`),
  ADD UNIQUE KEY `bill_no` (`bill_no`);

--
-- Indexes for table `bill_register_detail`
--
ALTER TABLE `bill_register_detail`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `bom_by_product`
--
ALTER TABLE `bom_by_product`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `bom_factory_overhead`
--
ALTER TABLE `bom_factory_overhead`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `bom_master`
--
ALTER TABLE `bom_master`
  ADD PRIMARY KEY (`bom_no`);

--
-- Indexes for table `bom_raw_material`
--
ALTER TABLE `bom_raw_material`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `bonus_type`
--
ALTER TABLE `bonus_type`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `booking_condition_setup`
--
ALTER TABLE `booking_condition_setup`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `branch`
--
ALTER TABLE `branch`
  ADD PRIMARY KEY (`BRANCH_ID`),
  ADD KEY `BRANCH_ID` (`BRANCH_ID`),
  ADD KEY `U_ID` (`U_ID`);

--
-- Indexes for table `branch_171225`
--
ALTER TABLE `branch_171225`
  ADD PRIMARY KEY (`BRANCH_ID`),
  ADD KEY `BRANCH_ID` (`BRANCH_ID`),
  ADD KEY `U_ID` (`U_ID`);

--
-- Indexes for table `broker`
--
ALTER TABLE `broker`
  ADD PRIMARY KEY (`broker_id`);

--
-- Indexes for table `broker_category`
--
ALTER TABLE `broker_category`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `broker_type`
--
ALTER TABLE `broker_type`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `brother_sister_detail`
--
ALTER TABLE `brother_sister_detail`
  ADD PRIMARY KEY (`FAMILY_BS_DID`),
  ADD KEY `FAMILY_BS_DID` (`FAMILY_BS_DID`),
  ADD KEY `FAMILY_M_ID` (`FAMILY_M_ID`),
  ADD KEY `U_ID` (`U_ID`);

--
-- Indexes for table `budget_balance`
--
ALTER TABLE `budget_balance`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `buyer_info`
--
ALTER TABLE `buyer_info`
  ADD PRIMARY KEY (`buyer_code`);

--
-- Indexes for table `case_details`
--
ALTER TABLE `case_details`
  ADD PRIMARY KEY (`case_id`);

--
-- Indexes for table `case_user`
--
ALTER TABLE `case_user`
  ADD PRIMARY KEY (`user_id`);

--
-- Indexes for table `category`
--
ALTER TABLE `category`
  ADD PRIMARY KEY (`category_id`);

--
-- Indexes for table `child_detail`
--
ALTER TABLE `child_detail`
  ADD PRIMARY KEY (`FAMILY_D_ID`),
  ADD KEY `FAMILY_D_ID` (`FAMILY_D_ID`),
  ADD KEY `FAMILY_M_ID` (`FAMILY_M_ID`),
  ADD KEY `U_ID` (`U_ID`);

--
-- Indexes for table `client_comm`
--
ALTER TABLE `client_comm`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `client_info`
--
ALTER TABLE `client_info`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `client_information`
--
ALTER TABLE `client_information`
  ADD PRIMARY KEY (`client_id`);

--
-- Indexes for table `cnf_company`
--
ALTER TABLE `cnf_company`
  ADD PRIMARY KEY (`company_id`);

--
-- Indexes for table `cnf_company_type`
--
ALTER TABLE `cnf_company_type`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `comment_list`
--
ALTER TABLE `comment_list`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `commercial_licence_info`
--
ALTER TABLE `commercial_licence_info`
  ADD PRIMARY KEY (`company_id`);

--
-- Indexes for table `commercial_licence_type`
--
ALTER TABLE `commercial_licence_type`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `commission_agent`
--
ALTER TABLE `commission_agent`
  ADD PRIMARY KEY (`ca_id`),
  ADD UNIQUE KEY `AREA_NAME` (`ca_name`),
  ADD KEY `AREA_CODE` (`ca_id`),
  ADD KEY `U_ID` (`U_ID`);

--
-- Indexes for table `company_info`
--
ALTER TABLE `company_info`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `company_id` (`cid`);

--
-- Indexes for table `config_group_class`
--
ALTER TABLE `config_group_class`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `config_template`
--
ALTER TABLE `config_template`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cons_budget_major_task`
--
ALTER TABLE `cons_budget_major_task`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cons_budget_master`
--
ALTER TABLE `cons_budget_master`
  ADD PRIMARY KEY (`budg_id`);

--
-- Indexes for table `cons_budget_material_details`
--
ALTER TABLE `cons_budget_material_details`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cooperative_rate`
--
ALTER TABLE `cooperative_rate`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cost_category`
--
ALTER TABLE `cost_category`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cost_center`
--
ALTER TABLE `cost_center`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `country`
--
ALTER TABLE `country`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `coutra`
--
ALTER TABLE `coutra`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `crm_access_type`
--
ALTER TABLE `crm_access_type`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `crm_assign_cp`
--
ALTER TABLE `crm_assign_cp`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `crm_assign_lp`
--
ALTER TABLE `crm_assign_lp`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `crm_campaign_management`
--
ALTER TABLE `crm_campaign_management`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `crm_company_category`
--
ALTER TABLE `crm_company_category`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `crm_company_group`
--
ALTER TABLE `crm_company_group`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `crm_comunication`
--
ALTER TABLE `crm_comunication`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `crm_comunication_20220924`
--
ALTER TABLE `crm_comunication_20220924`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `crm_com_detail`
--
ALTER TABLE `crm_com_detail`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `crm_com_detail_emp`
--
ALTER TABLE `crm_com_detail_emp`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `crm_com_detail_unassign`
--
ALTER TABLE `crm_com_detail_unassign`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `crm_country_management`
--
ALTER TABLE `crm_country_management`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `country_name` (`country_name`);

--
-- Indexes for table `crm_customer_info`
--
ALTER TABLE `crm_customer_info`
  ADD PRIMARY KEY (`dealer_code`);

--
-- Indexes for table `crm_customer_info_20220924`
--
ALTER TABLE `crm_customer_info_20220924`
  ADD PRIMARY KEY (`dealer_code`);

--
-- Indexes for table `crm_having_com`
--
ALTER TABLE `crm_having_com`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `crm_having_com_261122`
--
ALTER TABLE `crm_having_com_261122`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `crm_lead_activity`
--
ALTER TABLE `crm_lead_activity`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `crm_lead_activity_type`
--
ALTER TABLE `crm_lead_activity_type`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `crm_lead_contacts`
--
ALTER TABLE `crm_lead_contacts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `contact_phone` (`contact_phone`),
  ADD UNIQUE KEY `contact_email` (`contact_email`);

--
-- Indexes for table `crm_lead_log`
--
ALTER TABLE `crm_lead_log`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `crm_lead_master`
--
ALTER TABLE `crm_lead_master`
  ADD PRIMARY KEY (`lead_no`);

--
-- Indexes for table `crm_lead_products`
--
ALTER TABLE `crm_lead_products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `products` (`products`);

--
-- Indexes for table `crm_lead_service_detail`
--
ALTER TABLE `crm_lead_service_detail`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `crm_lead_source`
--
ALTER TABLE `crm_lead_source`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `source` (`source`);

--
-- Indexes for table `crm_lead_status`
--
ALTER TABLE `crm_lead_status`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `crm_lead_type`
--
ALTER TABLE `crm_lead_type`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `type` (`type`);

--
-- Indexes for table `crm_org_contacts`
--
ALTER TABLE `crm_org_contacts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `contact_email` (`contact_email`) USING BTREE,
  ADD KEY `contact_phone` (`contact_phone`);

--
-- Indexes for table `crm_postalcode_list`
--
ALTER TABLE `crm_postalcode_list`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `po_code` (`po_code`);

--
-- Indexes for table `crm_project`
--
ALTER TABLE `crm_project`
  ADD PRIMARY KEY (`PROJECT_ID`),
  ADD KEY `PROJECT_ID` (`PROJECT_ID`),
  ADD KEY `U_ID` (`U_ID`);

--
-- Indexes for table `crm_project_lead`
--
ALTER TABLE `crm_project_lead`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `crm_project_list`
--
ALTER TABLE `crm_project_list`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `project_name` (`project_name`);

--
-- Indexes for table `crm_project_org`
--
ALTER TABLE `crm_project_org`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `crm_property_list`
--
ALTER TABLE `crm_property_list`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `property_name` (`property_name`);

--
-- Indexes for table `crm_roll_assign`
--
ALTER TABLE `crm_roll_assign`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `crm_roll_assign_261122`
--
ALTER TABLE `crm_roll_assign_261122`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `crm_roll_type`
--
ALTER TABLE `crm_roll_type`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `crm_service`
--
ALTER TABLE `crm_service`
  ADD PRIMARY KEY (`service_id`);

--
-- Indexes for table `crm_service_261122`
--
ALTER TABLE `crm_service_261122`
  ADD PRIMARY KEY (`service_id`);

--
-- Indexes for table `crm_task_purpose`
--
ALTER TABLE `crm_task_purpose`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `purpose` (`purpose`);

--
-- Indexes for table `crm_type_of_lead`
--
ALTER TABLE `crm_type_of_lead`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `customer`
--
ALTER TABLE `customer`
  ADD PRIMARY KEY (`customer_id`);

--
-- Indexes for table `customer_message`
--
ALTER TABLE `customer_message`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `customer_notice`
--
ALTER TABLE `customer_notice`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `customer_taskmngr`
--
ALTER TABLE `customer_taskmngr`
  ADD PRIMARY KEY (`customer_id`);

--
-- Indexes for table `daily_action_plan_details`
--
ALTER TABLE `daily_action_plan_details`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `daily_action_plan_master`
--
ALTER TABLE `daily_action_plan_master`
  ADD PRIMARY KEY (`d_id`);

--
-- Indexes for table `daily_plan_details`
--
ALTER TABLE `daily_plan_details`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `daily_plan_master`
--
ALTER TABLE `daily_plan_master`
  ADD PRIMARY KEY (`d_id`);

--
-- Indexes for table `daily_progress`
--
ALTER TABLE `daily_progress`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `daily_progress_details`
--
ALTER TABLE `daily_progress_details`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `daily_progress_master`
--
ALTER TABLE `daily_progress_master`
  ADD PRIMARY KEY (`d_id`);

--
-- Indexes for table `daily_progress_setup`
--
ALTER TABLE `daily_progress_setup`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `daily_transaction`
--
ALTER TABLE `daily_transaction`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `damage_cause`
--
ALTER TABLE `damage_cause`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `database_info`
--
ALTER TABLE `database_info`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `company_id` (`company_id`),
  ADD UNIQUE KEY `db_name` (`db_name`);

--
-- Indexes for table `dealer_group`
--
ALTER TABLE `dealer_group`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `dealer_info`
--
ALTER TABLE `dealer_info`
  ADD PRIMARY KEY (`dealer_code`);

--
-- Indexes for table `dealer_info_171225`
--
ALTER TABLE `dealer_info_171225`
  ADD PRIMARY KEY (`dealer_code`);

--
-- Indexes for table `dealer_info_261224`
--
ALTER TABLE `dealer_info_261224`
  ADD PRIMARY KEY (`dealer_code`);

--
-- Indexes for table `dealer_info_foreign`
--
ALTER TABLE `dealer_info_foreign`
  ADD PRIMARY KEY (`dealer_code`),
  ADD UNIQUE KEY `dealer_code` (`dealer_code`);

--
-- Indexes for table `dealer_info_old`
--
ALTER TABLE `dealer_info_old`
  ADD PRIMARY KEY (`dealer_code`);

--
-- Indexes for table `dealer_pos`
--
ALTER TABLE `dealer_pos`
  ADD PRIMARY KEY (`dealer_code`),
  ADD UNIQUE KEY `contact_no` (`contact_no`);

--
-- Indexes for table `dealer_type`
--
ALTER TABLE `dealer_type`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `demotion_detail`
--
ALTER TABLE `demotion_detail`
  ADD PRIMARY KEY (`DEMOTION_D_ID`),
  ADD UNIQUE KEY `PROMOTION_D_ID` (`DEMOTION_D_ID`),
  ADD KEY `PROMOTION_M_ID` (`DEMOTION_M_ID`),
  ADD KEY `U_ID` (`U_ID`);

--
-- Indexes for table `demotion_reason`
--
ALTER TABLE `demotion_reason`
  ADD PRIMARY KEY (`REASON_CODE`),
  ADD KEY `ACTION_TYPE_CODE` (`REASON_CODE`),
  ADD KEY `U_ID` (`U_ID`);

--
-- Indexes for table `department`
--
ALTER TABLE `department`
  ADD PRIMARY KEY (`DEPT_ID`),
  ADD KEY `DEPT_ID` (`DEPT_ID`),
  ADD KEY `DEPT_U_ID` (`U_ID`);

--
-- Indexes for table `department-clouderp`
--
ALTER TABLE `department-clouderp`
  ADD PRIMARY KEY (`DEPT_ID`),
  ADD KEY `DEPT_ID` (`DEPT_ID`),
  ADD KEY `DEPT_U_ID` (`U_ID`);

--
-- Indexes for table `departmental_objection_detail`
--
ALTER TABLE `departmental_objection_detail`
  ADD PRIMARY KEY (`DEPARTMENTAL_OBJ_DID`),
  ADD KEY `DEPARTMENTAL_OBJ_DID` (`DEPARTMENTAL_OBJ_DID`),
  ADD KEY `DEPARTMENTAL_OBJ_MID` (`DEPARTMENTAL_OBJ_MID`),
  ADD KEY `U_ID` (`U_ID`);

--
-- Indexes for table `depertment_info`
--
ALTER TABLE `depertment_info`
  ADD PRIMARY KEY (`dept_id`);

--
-- Indexes for table `depreciation_rate`
--
ALTER TABLE `depreciation_rate`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `designation`
--
ALTER TABLE `designation`
  ADD PRIMARY KEY (`DESG_ID`),
  ADD KEY `DESC_ID` (`DESG_ID`),
  ADD KEY `DESG_U_ID` (`U_ID`);

--
-- Indexes for table `designation-clouderp`
--
ALTER TABLE `designation-clouderp`
  ADD PRIMARY KEY (`DESG_ID`),
  ADD KEY `DESC_ID` (`DESG_ID`),
  ADD KEY `DESG_U_ID` (`U_ID`);

--
-- Indexes for table `director_info`
--
ALTER TABLE `director_info`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `district_list`
--
ALTER TABLE `district_list`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `division`
--
ALTER TABLE `division`
  ADD PRIMARY KEY (`division_CODE`),
  ADD UNIQUE KEY `AREA_NAME` (`division_name`),
  ADD KEY `AREA_CODE` (`division_CODE`);

--
-- Indexes for table `document_upload`
--
ALTER TABLE `document_upload`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `domai`
--
ALTER TABLE `domai`
  ADD PRIMARY KEY (`DOMAIN_CODE`),
  ADD KEY `DOMAIN_CODE` (`DOMAIN_CODE`),
  ADD KEY `U_ID` (`U_ID`);

--
-- Indexes for table `domai-clouderp`
--
ALTER TABLE `domai-clouderp`
  ADD PRIMARY KEY (`DOMAIN_CODE`),
  ADD KEY `DOMAIN_CODE` (`DOMAIN_CODE`),
  ADD KEY `U_ID` (`U_ID`);

--
-- Indexes for table `driver_info`
--
ALTER TABLE `driver_info`
  ADD PRIMARY KEY (`driver_id`);

--
-- Indexes for table `education_detail`
--
ALTER TABLE `education_detail`
  ADD PRIMARY KEY (`EDUCATION_D_ID`),
  ADD UNIQUE KEY `WBQE_ID` (`EDUCATION_D_ID`),
  ADD KEY `U_ID` (`U_ID`),
  ADD KEY `WBQ_ID` (`EDUCATION_M_ID`);

--
-- Indexes for table `edu_institute`
--
ALTER TABLE `edu_institute`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `edu_qua`
--
ALTER TABLE `edu_qua`
  ADD PRIMARY KEY (`EDU_QUA_CODE`),
  ADD KEY `EDU_QUA_CODE` (`EDU_QUA_CODE`),
  ADD KEY `U_ID` (`U_ID`);

--
-- Indexes for table `edu_subject`
--
ALTER TABLE `edu_subject`
  ADD PRIMARY KEY (`SUBJECT_CODE`),
  ADD KEY `SUBJECT_CODE` (`SUBJECT_CODE`),
  ADD KEY `U_ID` (`U_ID`);

--
-- Indexes for table `ed_action_detail`
--
ALTER TABLE `ed_action_detail`
  ADD PRIMARY KEY (`ED_ACTION_DID`),
  ADD KEY `ED_ACTION_DID` (`ED_ACTION_DID`),
  ADD KEY `U_ID` (`U_ID`);

--
-- Indexes for table `employee_info`
--
ALTER TABLE `employee_info`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `emp_salary_scale`
--
ALTER TABLE `emp_salary_scale`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `error_check_details`
--
ALTER TABLE `error_check_details`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `error_type`
--
ALTER TABLE `error_type`
  ADD PRIMARY KEY (`error_id`);

--
-- Indexes for table `essential_info`
--
ALTER TABLE `essential_info`
  ADD PRIMARY KEY (`ESSENTIAL_ID`),
  ADD UNIQUE KEY `PPM_ID` (`ESSENTIAL_ID`),
  ADD KEY `PPG_ID` (`PBI_ID`),
  ADD KEY `U_ID` (`U_ID`);

--
-- Indexes for table `essential_info-backup`
--
ALTER TABLE `essential_info-backup`
  ADD PRIMARY KEY (`ESSENTIAL_ID`),
  ADD UNIQUE KEY `PPM_ID` (`ESSENTIAL_ID`),
  ADD KEY `PPG_ID` (`PBI_ID`),
  ADD KEY `PPM_VOTER_ID1` (`ESSENTIAL_VOTER_ID`),
  ADD KEY `U_ID` (`U_ID`);

--
-- Indexes for table `expense_head`
--
ALTER TABLE `expense_head`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `experience_detail`
--
ALTER TABLE `experience_detail`
  ADD PRIMARY KEY (`EXPERIENCE_DETAIL_ID`),
  ADD KEY `EXPERIENCE_DETAIL_ID` (`EXPERIENCE_DETAIL_ID`),
  ADD KEY `EXPERIENCE_MID` (`EXPERIENCE_MID`),
  ADD KEY `U_ID` (`U_ID`);

--
-- Indexes for table `family_master`
--
ALTER TABLE `family_master`
  ADD PRIMARY KEY (`FAMILY_M_ID`),
  ADD KEY `FAMILY_M_ID` (`FAMILY_M_ID`),
  ADD KEY `PBI_ID` (`PBI_ID`),
  ADD KEY `U_ID` (`U_ID`);

--
-- Indexes for table `farmer_info`
--
ALTER TABLE `farmer_info`
  ADD PRIMARY KEY (`dealer_code`);

--
-- Indexes for table `fa_item_group`
--
ALTER TABLE `fa_item_group`
  ADD PRIMARY KEY (`group_id`);

--
-- Indexes for table `fa_item_info`
--
ALTER TABLE `fa_item_info`
  ADD PRIMARY KEY (`item_id`),
  ADD UNIQUE KEY `item_name` (`item_name`),
  ADD KEY `item_id` (`item_id`,`finish_goods_code`);

--
-- Indexes for table `fa_item_sub_group`
--
ALTER TABLE `fa_item_sub_group`
  ADD PRIMARY KEY (`sub_group_id`);

--
-- Indexes for table `fa_register`
--
ALTER TABLE `fa_register`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `fg_production`
--
ALTER TABLE `fg_production`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `fg_transfer_details`
--
ALTER TABLE `fg_transfer_details`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `fg_transfer_master`
--
ALTER TABLE `fg_transfer_master`
  ADD PRIMARY KEY (`st_no`);

--
-- Indexes for table `field_officer`
--
ALTER TABLE `field_officer`
  ADD PRIMARY KEY (`emp_id`);

--
-- Indexes for table `final_item_list`
--
ALTER TABLE `final_item_list`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `financial_objection_detail`
--
ALTER TABLE `financial_objection_detail`
  ADD PRIMARY KEY (`FINANCIAL_OBJECTION_DID`),
  ADD UNIQUE KEY `ADMIN_ACTION_DID` (`FINANCIAL_OBJECTION_DID`),
  ADD KEY `ADMIN_ACTION_MID` (`FINANCIAL_OBJECTION_MID`),
  ADD KEY `U_ID` (`U_ID`);

--
-- Indexes for table `fiscal_term`
--
ALTER TABLE `fiscal_term`
  ADD PRIMARY KEY (`proj_id`,`fiscal_year`);

--
-- Indexes for table `fiscal_year_balance`
--
ALTER TABLE `fiscal_year_balance`
  ADD PRIMARY KEY (`fiscal_id`,`ledger_id`);

--
-- Indexes for table `fixed_asset_issue_details`
--
ALTER TABLE `fixed_asset_issue_details`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `fixed_asset_issue_master`
--
ALTER TABLE `fixed_asset_issue_master`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `fixed_asset_receive_details`
--
ALTER TABLE `fixed_asset_receive_details`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `fixed_asset_receive_master`
--
ALTER TABLE `fixed_asset_receive_master`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `format_ledger_group`
--
ALTER TABLE `format_ledger_group`
  ADD PRIMARY KEY (`group_id`);

--
-- Indexes for table `fuel_expense`
--
ALTER TABLE `fuel_expense`
  ADD PRIMARY KEY (`expense_no`);

--
-- Indexes for table `fuel_expense_detail`
--
ALTER TABLE `fuel_expense_detail`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id` (`id`);
