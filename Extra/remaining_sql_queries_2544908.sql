
--
-- Indexes for table `grace_type`
--
ALTER TABLE `grace_type`
  ADD PRIMARY KEY (`ID`),
  ADD UNIQUE KEY `ZONE_NAME` (`grace_type`),
  ADD KEY `ZONE_CODE` (`ID`);

--
-- Indexes for table `grade_settings`
--
ALTER TABLE `grade_settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `group_format`
--
ALTER TABLE `group_format`
  ADD PRIMARY KEY (`format_id`);

--
-- Indexes for table `guardian`
--
ALTER TABLE `guardian`
  ADD PRIMARY KEY (`GUARDIAN_ID`),
  ADD KEY `GUARDIAN_ID` (`GUARDIAN_ID`),
  ADD KEY `PBI_ID` (`PBI_ID`),
  ADD KEY `U_ID` (`U_ID`);

--
-- Indexes for table `hearing`
--
ALTER TABLE `hearing`
  ADD PRIMARY KEY (`hearing_id`);

--
-- Indexes for table `hrm_admin_action_detail`
--
ALTER TABLE `hrm_admin_action_detail`
  ADD PRIMARY KEY (`ADMIN_ACTION_DID`),
  ADD UNIQUE KEY `DEPARTMENTAL_OBJ_DID` (`ADMIN_ACTION_DID`),
  ADD KEY `DEPARTMENTAL_OBJ_MID` (`ADMIN_ACTION_MID`),
  ADD KEY `U_ID` (`U_ID`);

--
-- Indexes for table `hrm_attdump`
--
ALTER TABLE `hrm_attdump`
  ADD PRIMARY KEY (`sl`),
  ADD UNIQUE KEY `xenrollid` (`xenrollid`,`xtime`);

--
-- Indexes for table `hrm_attdump_auto`
--
ALTER TABLE `hrm_attdump_auto`
  ADD PRIMARY KEY (`sl`),
  ADD UNIQUE KEY `xenrollid` (`xenrollid`,`xtime`);

--
-- Indexes for table `hrm_attendence_final`
--
ALTER TABLE `hrm_attendence_final`
  ADD PRIMARY KEY (`id`),
  ADD KEY `mon` (`mon`,`year`,`PBI_ID`);

--
-- Indexes for table `hrm_attendence_final_last_backup_mk`
--
ALTER TABLE `hrm_attendence_final_last_backup_mk`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `hrm_att_summary`
--
ALTER TABLE `hrm_att_summary`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `sl` (`id`),
  ADD UNIQUE KEY `emp_id` (`emp_id`,`att_date`);

--
-- Indexes for table `hrm_att_summary_final`
--
ALTER TABLE `hrm_att_summary_final`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `sl` (`id`),
  ADD UNIQUE KEY `emp_id` (`emp_id`,`att_date`),
  ADD UNIQUE KEY `emp_id_2` (`emp_id`,`att_date`),
  ADD KEY `emp_id_3` (`emp_id`,`att_date`);

--
-- Indexes for table `hrm_att_summary_last_backup_mk`
--
ALTER TABLE `hrm_att_summary_last_backup_mk`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `sl` (`id`);

--
-- Indexes for table `hrm_course_diploma_detail`
--
ALTER TABLE `hrm_course_diploma_detail`
  ADD PRIMARY KEY (`CD_D_ID`),
  ADD UNIQUE KEY `EDUCATION_D_ID` (`CD_D_ID`),
  ADD KEY `EDUCATION_M_ID` (`CD_M_ID`),
  ADD KEY `U_ID` (`U_ID`);

--
-- Indexes for table `hrm_education_detail`
--
ALTER TABLE `hrm_education_detail`
  ADD PRIMARY KEY (`EDUCATION_D_ID`),
  ADD UNIQUE KEY `WBQE_ID` (`EDUCATION_D_ID`),
  ADD KEY `U_ID` (`U_ID`),
  ADD KEY `WBQ_ID` (`EDUCATION_M_ID`);

--
-- Indexes for table `hrm_employee_requisition`
--
ALTER TABLE `hrm_employee_requisition`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `hrm_experience_detail`
--
ALTER TABLE `hrm_experience_detail`
  ADD PRIMARY KEY (`EXPERIENCE_DETAIL_ID`),
  ADD KEY `EXPERIENCE_DETAIL_ID` (`EXPERIENCE_DETAIL_ID`),
  ADD KEY `EXPERIENCE_MID` (`EXPERIENCE_MID`),
  ADD KEY `U_ID` (`U_ID`);

--
-- Indexes for table `hrm_foc_info`
--
ALTER TABLE `hrm_foc_info`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `hrm_foc_rull_manage`
--
ALTER TABLE `hrm_foc_rull_manage`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `hrm_group`
--
ALTER TABLE `hrm_group`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `hrm_inout`
--
ALTER TABLE `hrm_inout`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `employee_id` (`employee_id`,`access_stamp`);

--
-- Indexes for table `hrm_iom_info`
--
ALTER TABLE `hrm_iom_info`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `hrm_leave_cat_manage`
--
ALTER TABLE `hrm_leave_cat_manage`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `hrm_leave_info`
--
ALTER TABLE `hrm_leave_info`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `hrm_leave_info_old`
--
ALTER TABLE `hrm_leave_info_old`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `hrm_leave_rull_manage`
--
ALTER TABLE `hrm_leave_rull_manage`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `hrm_leave_type`
--
ALTER TABLE `hrm_leave_type`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `hrm_machice_type`
--
ALTER TABLE `hrm_machice_type`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `hrm_moblie_bill`
--
ALTER TABLE `hrm_moblie_bill`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `hrm_od_info`
--
ALTER TABLE `hrm_od_info`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `hrm_od_type`
--
ALTER TABLE `hrm_od_type`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `hrm_offical_tour`
--
ALTER TABLE `hrm_offical_tour`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `hrm_offical_tour_settle`
--
ALTER TABLE `hrm_offical_tour_settle`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `hrm_off_board`
--
ALTER TABLE `hrm_off_board`
  ADD PRIMARY KEY (`PF_STATUS_ID`),
  ADD UNIQUE KEY `ESSENTIAL_ID` (`PF_STATUS_ID`),
  ADD KEY `ESSENTIAL_VOTER_ID` (`acc_clearance`),
  ADD KEY `PBI_ID` (`PBI_ID`),
  ADD KEY `U_ID` (`U_ID`);

--
-- Indexes for table `hrm_payroll_setup`
--
ALTER TABLE `hrm_payroll_setup`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `hrm_pf_type_info`
--
ALTER TABLE `hrm_pf_type_info`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `hrm_portal_setup`
--
ALTER TABLE `hrm_portal_setup`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `hrm_roster_allocation`
--
ALTER TABLE `hrm_roster_allocation`
  ADD PRIMARY KEY (`id`),
  ADD KEY `PBI_ID` (`PBI_ID`,`roster_date`);

--
-- Indexes for table `hrm_roster_allocation-clouderp`
--
ALTER TABLE `hrm_roster_allocation-clouderp`
  ADD PRIMARY KEY (`id`),
  ADD KEY `PBI_ID` (`PBI_ID`,`roster_date`);

--
-- Indexes for table `hrm_roster_point`
--
ALTER TABLE `hrm_roster_point`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `hrm_schedule_info`
--
ALTER TABLE `hrm_schedule_info`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `hrm_user_access`
--
ALTER TABLE `hrm_user_access`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `emp_id` (`emp_id`);

--
-- Indexes for table `hs_code`
--
ALTER TABLE `hs_code`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `ims_details`
--
ALTER TABLE `ims_details`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `ims_master`
--
ALTER TABLE `ims_master`
  ADD PRIMARY KEY (`ims_no`);

--
-- Indexes for table `inco_tearms`
--
ALTER TABLE `inco_tearms`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `increment_detail`
--
ALTER TABLE `increment_detail`
  ADD PRIMARY KEY (`INCREMENT_D_ID`),
  ADD UNIQUE KEY `DEMOTION_D_ID` (`INCREMENT_D_ID`),
  ADD KEY `DEMOTION_M_ID` (`INCREMENT_M_ID`),
  ADD KEY `U_ID` (`U_ID`);

--
-- Indexes for table `insurance_company`
--
ALTER TABLE `insurance_company`
  ADD PRIMARY KEY (`company_id`);

--
-- Indexes for table `insurance_company_type`
--
ALTER TABLE `insurance_company_type`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `insurance_payment_voucher`
--
ALTER TABLE `insurance_payment_voucher`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `insurance_refund_voucher`
--
ALTER TABLE `insurance_refund_voucher`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `inventory_stock`
--
ALTER TABLE `inventory_stock`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `item_id` (`item_id`,`warehouse_id`);

--
-- Indexes for table `inventory_stock_transfer`
--
ALTER TABLE `inventory_stock_transfer`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `inventory_type`
--
ALTER TABLE `inventory_type`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `issue_invoice`
--
ALTER TABLE `issue_invoice`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `issue_type`
--
ALTER TABLE `issue_type`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `item_brand`
--
ALTER TABLE `item_brand`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `item_category`
--
ALTER TABLE `item_category`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `item_group`
--
ALTER TABLE `item_group`
  ADD PRIMARY KEY (`group_id`);

--
-- Indexes for table `item_info`
--
ALTER TABLE `item_info`
  ADD PRIMARY KEY (`item_id`),
  ADD UNIQUE KEY `item_name` (`item_name`),
  ADD KEY `item_id` (`item_id`,`finish_goods_code`);

--
-- Indexes for table `item_info_051025`
--
ALTER TABLE `item_info_051025`
  ADD PRIMARY KEY (`item_id`),
  ADD UNIQUE KEY `item_name` (`item_name`),
  ADD KEY `item_id` (`item_id`,`finish_goods_code`);

--
-- Indexes for table `item_info_261224`
--
ALTER TABLE `item_info_261224`
  ADD PRIMARY KEY (`item_id`),
  ADD UNIQUE KEY `item_name` (`item_name`),
  ADD KEY `item_id` (`item_id`,`finish_goods_code`);

--
-- Indexes for table `item_info_del`
--
ALTER TABLE `item_info_del`
  ADD PRIMARY KEY (`item_id`),
  ADD UNIQUE KEY `item_name` (`item_name`),
  ADD KEY `item_id` (`item_id`,`finish_goods_code`);

--
-- Indexes for table `item_info_mep`
--
ALTER TABLE `item_info_mep`
  ADD PRIMARY KEY (`item_id`),
  ADD UNIQUE KEY `item_name` (`item_name`);

--
-- Indexes for table `item_info_oldNOV22`
--
ALTER TABLE `item_info_oldNOV22`
  ADD PRIMARY KEY (`item_id`),
  ADD UNIQUE KEY `item_name` (`item_name`),
  ADD KEY `item_id` (`item_id`,`finish_goods_code`);

--
-- Indexes for table `item_reorder_position`
--
ALTER TABLE `item_reorder_position`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `item_sale_issue`
--
ALTER TABLE `item_sale_issue`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `sale_date` (`sale_date`,`item_id`,`se_id`);

--
-- Indexes for table `item_subcategory`
--
ALTER TABLE `item_subcategory`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `item_sub_group`
--
ALTER TABLE `item_sub_group`
  ADD PRIMARY KEY (`sub_group_id`);

--
-- Indexes for table `item_sub_group_261224`
--
ALTER TABLE `item_sub_group_261224`
  ADD PRIMARY KEY (`sub_group_id`);

--
-- Indexes for table `job_location_type`
--
ALTER TABLE `job_location_type`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `job_status`
--
ALTER TABLE `job_status`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `journal`
--
ALTER TABLE `journal`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `journal_010225`
--
ALTER TABLE `journal_010225`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `journal_03102023`
--
ALTER TABLE `journal_03102023`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `journal_050325`
--
ALTER TABLE `journal_050325`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `journal_060725`
--
ALTER TABLE `journal_060725`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `journal_071222`
--
ALTER TABLE `journal_071222`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `journal_100325`
--
ALTER TABLE `journal_100325`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `journal_101224`
--
ALTER TABLE `journal_101224`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `journal_220325`
--
ALTER TABLE `journal_220325`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `journal_250825`
--
ALTER TABLE `journal_250825`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `journal_261224`
--
ALTER TABLE `journal_261224`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `journal_270125`
--
ALTER TABLE `journal_270125`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `journal_270825`
--
ALTER TABLE `journal_270825`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `journal_20230731`
--
ALTER TABLE `journal_20230731`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `journal_20250102`
--
ALTER TABLE `journal_20250102`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `journal_asset_item`
--
ALTER TABLE `journal_asset_item`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `journal_del`
--
ALTER TABLE `journal_del`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `journal_info`
--
ALTER TABLE `journal_info`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `journal_item`
--
ALTER TABLE `journal_item`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `journal_item_030325`
--
ALTER TABLE `journal_item_030325`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `journal_item_040825`
--
ALTER TABLE `journal_item_040825`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `journal_item_060725`
--
ALTER TABLE `journal_item_060725`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `journal_item_100325`
--
ALTER TABLE `journal_item_100325`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `journal_item_161025`
--
ALTER TABLE `journal_item_161025`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `journal_item_190825`
--
ALTER TABLE `journal_item_190825`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `journal_item_200225`
--
ALTER TABLE `journal_item_200225`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `journal_item_210725`
--
ALTER TABLE `journal_item_210725`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `journal_item_220525`
--
ALTER TABLE `journal_item_220525`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `journal_item_250225`
--
ALTER TABLE `journal_item_250225`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `journal_item_261124`
--
ALTER TABLE `journal_item_261124`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `journal_item_261224`
--
ALTER TABLE `journal_item_261224`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `journal_item_270125`
--
ALTER TABLE `journal_item_270125`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `journal_item_270825`
--
ALTER TABLE `journal_item_270825`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `journal_item_280625`
--
ALTER TABLE `journal_item_280625`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `journal_item_300425`
--
ALTER TABLE `journal_item_300425`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `journal_item_300825`
--
ALTER TABLE `journal_item_300825`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `journal_item_del`
--
ALTER TABLE `journal_item_del`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `journal_item_delete_log`
--
ALTER TABLE `journal_item_delete_log`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `journal_item_monir`
--
ALTER TABLE `journal_item_monir`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `journal_item_monir_210725`
--
ALTER TABLE `journal_item_monir_210725`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `journal_item_omar`
--
ALTER TABLE `journal_item_omar`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `journal_old`
--
ALTER TABLE `journal_old`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `lc_bank_entry`
--
ALTER TABLE `lc_bank_entry`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `id` (`id`);

--
-- Indexes for table `lc_bank_payment`
--
ALTER TABLE `lc_bank_payment`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `id` (`id`);

--
-- Indexes for table `lc_bill_category`
--
ALTER TABLE `lc_bill_category`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `lc_bill_category_back_up`
--
ALTER TABLE `lc_bill_category_back_up`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `lc_bill_payment`
--
ALTER TABLE `lc_bill_payment`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `lc_bill_type`
--
ALTER TABLE `lc_bill_type`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `lc_bill_type_back_up`
--
ALTER TABLE `lc_bill_type_back_up`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `lc_buyer`
--
ALTER TABLE `lc_buyer`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `ledger_id` (`ledger_id`);

--
-- Indexes for table `lc_buyer_category`
--
ALTER TABLE `lc_buyer_category`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `lc_commercial_invoice`
--
ALTER TABLE `lc_commercial_invoice`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `lc_entitlement`
--
ALTER TABLE `lc_entitlement`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `lc_item_unit`
--
ALTER TABLE `lc_item_unit`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `lc_ledger_config`
--
ALTER TABLE `lc_ledger_config`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `lc_loan_type`
--
ALTER TABLE `lc_loan_type`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `lc_ltr_loan`
--
ALTER TABLE `lc_ltr_loan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `lc_master`
--
ALTER TABLE `lc_master`
  ADD UNIQUE KEY `id` (`lc_no`);

--
-- Indexes for table `lc_number_setup`
--
ALTER TABLE `lc_number_setup`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `id` (`id`);

--
-- Indexes for table `lc_part`
--
ALTER TABLE `lc_part`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `lc_pi_reference_setup`
--
ALTER TABLE `lc_pi_reference_setup`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `id` (`id`);

--
-- Indexes for table `lc_product_category`
--
ALTER TABLE `lc_product_category`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `lc_product_item`
--
ALTER TABLE `lc_product_item`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `lc_provision_payment`
--
ALTER TABLE `lc_provision_payment`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `lc_purchase_closing`
--
ALTER TABLE `lc_purchase_closing`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `lc_purchase_invoice`
--
ALTER TABLE `lc_purchase_invoice`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `lc_purchase_journal`
--
ALTER TABLE `lc_purchase_journal`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `lc_purchase_master`
--
ALTER TABLE `lc_purchase_master`
  ADD PRIMARY KEY (`po_no`);

--
-- Indexes for table `lc_purchase_master_old`
--
ALTER TABLE `lc_purchase_master_old`
  ADD PRIMARY KEY (`po_no`);

--
-- Indexes for table `lc_purchase_receive`
--
ALTER TABLE `lc_purchase_receive`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `lc_purchase_shipment`
--
ALTER TABLE `lc_purchase_shipment`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `lc_receive`
--
ALTER TABLE `lc_receive`
  ADD UNIQUE KEY `id` (`id`),
  ADD UNIQUE KEY `pi_id` (`pi_id`);

--
-- Indexes for table `lc_type`
--
ALTER TABLE `lc_type`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `lc_workorder`
--
ALTER TABLE `lc_workorder`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `lc_workorder_chalan`
--
ALTER TABLE `lc_workorder_chalan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `lc_workorder_details`
--
ALTER TABLE `lc_workorder_details`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `leave_detail`
--
ALTER TABLE `leave_detail`
  ADD PRIMARY KEY (`LEAVE_D_ID`),
  ADD UNIQUE KEY `EDUCATION_D_ID` (`LEAVE_D_ID`),
  ADD KEY `EDUCATION_M_ID` (`LEAVE_M_ID`),
  ADD KEY `U_ID` (`U_ID`);

--
-- Indexes for table `ledger_group`
--
ALTER TABLE `ledger_group`
  ADD PRIMARY KEY (`group_id`);

--
-- Indexes for table `ledger_group_100325`
--
ALTER TABLE `ledger_group_100325`
  ADD PRIMARY KEY (`group_id`);

--
-- Indexes for table `ledger_group_111025`
--
ALTER TABLE `ledger_group_111025`
  ADD PRIMARY KEY (`group_id`);

--
-- Indexes for table `ledger_group_delete_log`
--
ALTER TABLE `ledger_group_delete_log`
  ADD PRIMARY KEY (`group_id`);

--
-- Indexes for table `ledger_group_tecno`
--
ALTER TABLE `ledger_group_tecno`
  ADD PRIMARY KEY (`group_id`);

--
-- Indexes for table `license_all_records`
--
ALTER TABLE `license_all_records`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `type` (`type`);

--
-- Indexes for table `license_documents`
--
ALTER TABLE `license_documents`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `license_type`
--
ALTER TABLE `license_type`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `loan_assign`
--
ALTER TABLE `loan_assign`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `loan_assign_101224`
--
ALTER TABLE `loan_assign_101224`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `loan_assign_190125`
--
ALTER TABLE `loan_assign_190125`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `loan_assign_300825`
--
ALTER TABLE `loan_assign_300825`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `loan_assign_311224`
--
ALTER TABLE `loan_assign_311224`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `loan_details`
--
ALTER TABLE `loan_details`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `loan_journal`
--
ALTER TABLE `loan_journal`
  ADD PRIMARY KEY (`sr_loan_id`);

--
-- Indexes for table `loan_master`
--
ALTER TABLE `loan_master`
  ADD PRIMARY KEY (`loan_no`);

--
-- Indexes for table `loan_type`
--
ALTER TABLE `loan_type`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `location`
--
ALTER TABLE `location`
  ADD PRIMARY KEY (`l_id`);

--
-- Indexes for table `login_pms`
--
ALTER TABLE `login_pms`
  ADD PRIMARY KEY (`UID`),
  ADD KEY `UID` (`UID`);

--
-- Indexes for table `mail_forwarding`
--
ALTER TABLE `mail_forwarding`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `maintenance_expense`
--
ALTER TABLE `maintenance_expense`
  ADD PRIMARY KEY (`expense_no`);

--
-- Indexes for table `maintenance_expense_detail`
--
ALTER TABLE `maintenance_expense_detail`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id` (`id`);

--
-- Indexes for table `marketing_person`
--
ALTER TABLE `marketing_person`
  ADD PRIMARY KEY (`person_code`);

--
-- Indexes for table `marketing_team`
--
ALTER TABLE `marketing_team`
  ADD PRIMARY KEY (`team_code`);

--
-- Indexes for table `master_requisition_details`
--
ALTER TABLE `master_requisition_details`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `master_requisition_master`
--
ALTER TABLE `master_requisition_master`
  ADD PRIMARY KEY (`req_no`);

--
-- Indexes for table `master_wip_details`
--
ALTER TABLE `master_wip_details`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `master_wip_master`
--
ALTER TABLE `master_wip_master`
  ADD PRIMARY KEY (`req_no`);

--
-- Indexes for table `member_info`
--
ALTER TABLE `member_info`
  ADD PRIMARY KEY (`id`,`dir_id`,`acc_no`);

--
-- Indexes for table `merchandizer_info`
--
ALTER TABLE `merchandizer_info`
  ADD PRIMARY KEY (`merchandizer_code`);

--
-- Indexes for table `mis_assign_person`
--
ALTER TABLE `mis_assign_person`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `mis_location_info`
--
ALTER TABLE `mis_location_info`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `mis_module_info`
--
ALTER TABLE `mis_module_info`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `mis_task`
--
ALTER TABLE `mis_task`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `mis_task_assign`
--
ALTER TABLE `mis_task_assign`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `mis_task_priority`
--
ALTER TABLE `mis_task_priority`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `mis_task_type`
--
ALTER TABLE `mis_task_type`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `mode_of_transport`
--
ALTER TABLE `mode_of_transport`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `module_list`
--
ALTER TABLE `module_list`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `months`
--
ALTER TABLE `months`
  ADD PRIMARY KEY (`month_id`);

--
-- Indexes for table `month_fridays`
--
ALTER TABLE `month_fridays`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `month_type`
--
ALTER TABLE `month_type`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `motorcycle_install`
--
ALTER TABLE `motorcycle_install`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `motor_cycle_detail`
--
ALTER TABLE `motor_cycle_detail`
  ADD PRIMARY KEY (`MOTOR_CYCLE_D_CODE`),
  ADD KEY `MOTOR_CYCLE_D_CODE` (`MOTOR_CYCLE_D_CODE`),
  ADD KEY `MOTOR_CYCLE_M_CODE` (`MOTOR_CYCLE_M_CODE`),
  ADD KEY `U_ID` (`U_ID`);

--
-- Indexes for table `nis`
--
ALTER TABLE `nis`
  ADD PRIMARY KEY (`NIS_CODE`),
  ADD KEY `NIS_CODE` (`NIS_CODE`),
  ADD KEY `PBI_ID` (`PBI_ID`),
  ADD KEY `U_ID` (`U_ID`);

--
-- Indexes for table `nominee_detail`
--
ALTER TABLE `nominee_detail`
  ADD PRIMARY KEY (`NOMINEE_DETAIL_ID`),
  ADD UNIQUE KEY `WBN_ID` (`NOMINEE_DETAIL_ID`),
  ADD KEY `U_ID` (`U_ID`),
  ADD KEY `WBLP_ID` (`NOMINEE_MASTER_ID`);

--
-- Indexes for table `notice`
--
ALTER TABLE `notice`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `id` (`id`);

--
-- Indexes for table `od_type`
--
ALTER TABLE `od_type`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `office_expense`
--
ALTER TABLE `office_expense`
  ADD PRIMARY KEY (`expense_no`);

--
-- Indexes for table `office_expense_detail`
--
ALTER TABLE `office_expense_detail`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id` (`id`);

--
-- Indexes for table `office_location`
--
ALTER TABLE `office_location`
  ADD PRIMARY KEY (`ID`),
  ADD UNIQUE KEY `ZONE_NAME` (`LOCATION_NAME`),
  ADD KEY `ZONE_CODE` (`ID`);

--
-- Indexes for table `office_timing`
--
ALTER TABLE `office_timing`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `Old_project`
--
ALTER TABLE `Old_project`
  ADD PRIMARY KEY (`PROJECT_ID`),
  ADD KEY `PROJECT_ID` (`PROJECT_ID`),
  ADD KEY `U_ID` (`U_ID`);

--
-- Indexes for table `paid_booking`
--
ALTER TABLE `paid_booking`
  ADD PRIMARY KEY (`booking_id`),
  ADD UNIQUE KEY `booking_year` (`booking_year`,`booking_number_eng`);

--
-- Indexes for table `paid_booking111`
--
ALTER TABLE `paid_booking111`
  ADD PRIMARY KEY (`booking_id`);

--
-- Indexes for table `paid_booking_051025`
--
ALTER TABLE `paid_booking_051025`
  ADD PRIMARY KEY (`booking_id`),
  ADD UNIQUE KEY `booking_year` (`booking_year`,`booking_number_eng`);

--
-- Indexes for table `paid_booking_130125`
--
ALTER TABLE `paid_booking_130125`
  ADD PRIMARY KEY (`booking_id`);

--
-- Indexes for table `paid_booking_240425`
--
ALTER TABLE `paid_booking_240425`
  ADD PRIMARY KEY (`booking_id`);

--
-- Indexes for table `parent_category`
--
ALTER TABLE `parent_category`
  ADD PRIMARY KEY (`cat_id`);

--
-- Indexes for table `payment`
--
ALTER TABLE `payment`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `payment_method`
--
ALTER TABLE `payment_method`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `payment_vendor`
--
ALTER TABLE `payment_vendor`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `payroll_common_deduction`
--
ALTER TABLE `payroll_common_deduction`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `payroll_config`
--
ALTER TABLE `payroll_config`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `payroll_special_head`
--
ALTER TABLE `payroll_special_head`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `PBI_Section`
--
ALTER TABLE `PBI_Section`
  ADD PRIMARY KEY (`sec_id`);

--
-- Indexes for table `performance_appraisal`
--
ALTER TABLE `performance_appraisal`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `personnel_basic_info`
--
ALTER TABLE `personnel_basic_info`
  ADD PRIMARY KEY (`PBI_ID`),
  ADD UNIQUE KEY `PBI_CODE` (`PBI_CODE`),
  ADD KEY `DEPT_ID` (`DEPT_ID`),
  ADD KEY `DESG_ID` (`DESG_ID`),
  ADD KEY `PPG_ID` (`PBI_ID`),
  ADD KEY `PROJECT_ID` (`nid`),
  ADD KEY `USER_ID` (`U_ID`);

--
-- Indexes for table `personnel_basic_info-clouderp`
--
ALTER TABLE `personnel_basic_info-clouderp`
  ADD PRIMARY KEY (`PBI_ID`),
  ADD KEY `DEPT_ID` (`DEPT_ID`),
  ADD KEY `DESG_ID` (`DESG_ID`),
  ADD KEY `PPG_ID` (`PBI_ID`),
  ADD KEY `PROJECT_ID` (`PROJECT_ID`),
  ADD KEY `USER_ID` (`U_ID`);

--
-- Indexes for table `personnel_basic_info_dem`
--
ALTER TABLE `personnel_basic_info_dem`
  ADD PRIMARY KEY (`PBI_ID`);

--
-- Indexes for table `pf_status`
--
ALTER TABLE `pf_status`
  ADD PRIMARY KEY (`PF_STATUS_ID`),
  ADD UNIQUE KEY `ESSENTIAL_ID` (`PF_STATUS_ID`),
  ADD UNIQUE KEY `PF_STATUS_ID` (`PF_STATUS_ID`),
  ADD KEY `PBI_ID` (`PBI_ID`);

--
-- Indexes for table `pf_status_old`
--
ALTER TABLE `pf_status_old`
  ADD PRIMARY KEY (`PF_STATUS_ID`),
  ADD UNIQUE KEY `ESSENTIAL_ID` (`PF_STATUS_ID`),
  ADD KEY `ESSENTIAL_VOTER_ID` (`PF_STATUS_G_CERTIFY_LETTER`),
  ADD KEY `PBI_ID` (`PBI_ID`),
  ADD KEY `U_ID` (`U_ID`);

--
-- Indexes for table `pi_details`
--
ALTER TABLE `pi_details`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pi_master`
--
ALTER TABLE `pi_master`
  ADD UNIQUE KEY `id` (`id`);

--
-- Indexes for table `pi_terms_condition`
--
ALTER TABLE `pi_terms_condition`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pi_type`
--
ALTER TABLE `pi_type`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `plant_information`
--
ALTER TABLE `plant_information`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `posting`
--
ALTER TABLE `posting`
  ADD PRIMARY KEY (`POSTING_CODE`),
  ADD KEY `PBI_ID` (`PBI_ID`),
  ADD KEY `POSTING_CODE` (`POSTING_CODE`),
  ADD KEY `U_ID` (`U_ID`);

--
-- Indexes for table `pos_gift_offer`
--
ALTER TABLE `pos_gift_offer`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pos_payment`
--
ALTER TABLE `pos_payment`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pos_payment20230922`
--
ALTER TABLE `pos_payment20230922`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `production_factory_overhead`
--
ALTER TABLE `production_factory_overhead`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `production_floor_issue_detail`
--
ALTER TABLE `production_floor_issue_detail`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `production_floor_issue_master`
--
ALTER TABLE `production_floor_issue_master`
  ADD PRIMARY KEY (`pi_no`);

--
-- Indexes for table `production_floor_receive_detail`
--
ALTER TABLE `production_floor_receive_detail`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `production_floor_receive_detail_receipe_consumption`
--
ALTER TABLE `production_floor_receive_detail_receipe_consumption`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `production_floor_receive_master`
--
ALTER TABLE `production_floor_receive_master`
  ADD PRIMARY KEY (`pr_no`);

--
-- Indexes for table `production_floor_return_detail`
--
ALTER TABLE `production_floor_return_detail`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `production_floor_return_master`
--
ALTER TABLE `production_floor_return_master`
  ADD PRIMARY KEY (`pr_no`);

--
-- Indexes for table `production_ingredient_detail`
--
ALTER TABLE `production_ingredient_detail`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `production_ingredient_formula`
--
ALTER TABLE `production_ingredient_formula`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `production_issue_detail`
--
ALTER TABLE `production_issue_detail`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `production_issue_detail_omar`
--
ALTER TABLE `production_issue_detail_omar`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `production_issue_master`
--
ALTER TABLE `production_issue_master`
  ADD PRIMARY KEY (`pi_no`);

--
-- Indexes for table `production_issue_master_omar`
--
ALTER TABLE `production_issue_master_omar`
  ADD PRIMARY KEY (`pi_no`);

--
-- Indexes for table `production_line`
--
ALTER TABLE `production_line`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `production_line_fg`
--
ALTER TABLE `production_line_fg`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `line_id` (`line_id`,`fg_item_id`);

--
-- Indexes for table `production_line_raw`
--
ALTER TABLE `production_line_raw`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `line_id` (`line_id`,`fg_item_id`);

--
-- Indexes for table `production_plan_order`
--
ALTER TABLE `production_plan_order`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `production_receive_detail`
--
ALTER TABLE `production_receive_detail`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `production_receive_master`
--
ALTER TABLE `production_receive_master`
  ADD PRIMARY KEY (`pr_no`);

--
-- Indexes for table `production_rm_consumption`
--
ALTER TABLE `production_rm_consumption`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `production_target`
--
ALTER TABLE `production_target`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `product_asign`
--
ALTER TABLE `product_asign`
  ADD PRIMARY KEY (`asign_id`);

--
-- Indexes for table `product_group`
--
ALTER TABLE `product_group`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `profession`
--
ALTER TABLE `profession`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `project`
--
ALTER TABLE `project`
  ADD PRIMARY KEY (`PROJECT_ID`),
  ADD KEY `PROJECT_ID` (`PROJECT_ID`),
  ADD KEY `U_ID` (`U_ID`);

--
-- Indexes for table `project_info`
--
ALTER TABLE `project_info`
  ADD PRIMARY KEY (`proj_id`);

--
-- Indexes for table `project_list`
--
ALTER TABLE `project_list`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `project_staff_detail`
--
ALTER TABLE `project_staff_detail`
  ADD PRIMARY KEY (`PS_D_ID`),
  ADD UNIQUE KEY `CD_D_ID` (`PS_D_ID`),
  ADD KEY `CD_M_ID` (`PS_M_ID`),
  ADD KEY `U_ID` (`U_ID`);

--
-- Indexes for table `promotion_detail`
--
ALTER TABLE `promotion_detail`
  ADD PRIMARY KEY (`PROMOTION_D_ID`),
  ADD KEY `PROMOTION_D_ID` (`PROMOTION_D_ID`),
  ADD KEY `PROMOTION_M_ID` (`PROMOTION_M_ID`),
  ADD KEY `U_ID` (`U_ID`);

--
-- Indexes for table `provident_fund`
--
ALTER TABLE `provident_fund`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `purchase_invoice`
--
ALTER TABLE `purchase_invoice`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `id` (`id`);

--
-- Indexes for table `purchase_invoice_200225`
--
ALTER TABLE `purchase_invoice_200225`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `id` (`id`);

--
-- Indexes for table `purchase_invoice_270825`
--
ALTER TABLE `purchase_invoice_270825`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `id` (`id`);

--
-- Indexes for table `purchase_item_return_details`
--
ALTER TABLE `purchase_item_return_details`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `purchase_item_return_master`
--
ALTER TABLE `purchase_item_return_master`
  ADD PRIMARY KEY (`oi_no`);

--
-- Indexes for table `purchase_master`
--
ALTER TABLE `purchase_master`
  ADD PRIMARY KEY (`po_no`);

--
-- Indexes for table `purchase_master_270825`
--
ALTER TABLE `purchase_master_270825`
  ADD PRIMARY KEY (`po_no`);

--
-- Indexes for table `purchase_receive`
--
ALTER TABLE `purchase_receive`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `purchase_receive_200225`
--
ALTER TABLE `purchase_receive_200225`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `purchase_receive_270825`
--
ALTER TABLE `purchase_receive_270825`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `purchase_receive_asset`
--
ALTER TABLE `purchase_receive_asset`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `purchase_return_details`
--
ALTER TABLE `purchase_return_details`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `purchase_return_details_100325`
--
ALTER TABLE `purchase_return_details_100325`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `purchase_return_master`
--
ALTER TABLE `purchase_return_master`
  ADD PRIMARY KEY (`pr_no`);

--
-- Indexes for table `purchase_return_master_100325`
--
ALTER TABLE `purchase_return_master_100325`
  ADD PRIMARY KEY (`pr_no`);

--
-- Indexes for table `purchase_return_type`
--
ALTER TABLE `purchase_return_type`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `quarter_detail`
--
ALTER TABLE `quarter_detail`
  ADD PRIMARY KEY (`QUARTER_DID`),
  ADD KEY `QUARTER_DID` (`QUARTER_DID`),
  ADD KEY `QUARTER_MID` (`QUARTER_MID`),
  ADD KEY `U_ID` (`U_ID`);

--
-- Indexes for table `quotation_detail`
--
ALTER TABLE `quotation_detail`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `quotation_master`
--
ALTER TABLE `quotation_master`
  ADD PRIMARY KEY (`quotation_no`);

--
-- Indexes for table `receipt`
--
ALTER TABLE `receipt`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `receipt_from_customer`
--
ALTER TABLE `receipt_from_customer`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `recipe_issue_detail`
--
ALTER TABLE `recipe_issue_detail`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `recipe_issue_master`
--
ALTER TABLE `recipe_issue_master`
  ADD PRIMARY KEY (`pi_no`);

--
-- Indexes for table `reference_person`
--
ALTER TABLE `reference_person`
  ADD PRIMARY KEY (`RPERSON_ID`),
  ADD UNIQUE KEY `GUARDIAN_ID` (`RPERSON_ID`),
  ADD KEY `PBI_ID` (`PBI_ID`),
  ADD KEY `RPERSON_F_OID` (`RPERSON_F_OID`),
  ADD KEY `RPERSON_S_OID` (`RPERSON_S_OID`),
  ADD KEY `U_ID` (`U_ID`);

--
-- Indexes for table `regUser`
--
ALTER TABLE `regUser`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `relation`
--
ALTER TABLE `relation`
  ADD PRIMARY KEY (`RELATION_CODE`),
  ADD KEY `RELATION_CODE` (`RELATION_CODE`),
  ADD KEY `U_ID` (`U_ID`);

--
-- Indexes for table `relative_detail`
--
ALTER TABLE `relative_detail`
  ADD PRIMARY KEY (`RELATIVE_D_ID`),
  ADD UNIQUE KEY `PROMOTION_D_ID` (`RELATIVE_D_ID`),
  ADD KEY `PROMOTION_M_ID` (`RELATIVE_M_ID`),
  ADD KEY `RELATIVE_PBI_ID` (`RELATIVE_ID`),
  ADD KEY `U_ID` (`U_ID`);

--
-- Indexes for table `requisition_fg_master`
--
ALTER TABLE `requisition_fg_master`
  ADD PRIMARY KEY (`req_no`);

--
-- Indexes for table `requisition_fg_order`
--
ALTER TABLE `requisition_fg_order`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `requisition_master`
--
ALTER TABLE `requisition_master`
  ADD PRIMARY KEY (`req_no`);

--
-- Indexes for table `requisition_master_cfr`
--
ALTER TABLE `requisition_master_cfr`
  ADD PRIMARY KEY (`req_no`);

--
-- Indexes for table `requisition_master_stationary`
--
ALTER TABLE `requisition_master_stationary`
  ADD PRIMARY KEY (`req_no`);

--
-- Indexes for table `requisition_order`
--
ALTER TABLE `requisition_order`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `requisition_order_cfr`
--
ALTER TABLE `requisition_order_cfr`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `requisition_order_stationary`
--
ALTER TABLE `requisition_order_stationary`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `requisition_order_stationary_310725`
--
ALTER TABLE `requisition_order_stationary_310725`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `return_invoice`
--
ALTER TABLE `return_invoice`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `rm_consumption`
--
ALTER TABLE `rm_consumption`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `salary_advance`
--
ALTER TABLE `salary_advance`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `salary_attendence`
--
ALTER TABLE `salary_attendence`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `salary_attendence_old`
--
ALTER TABLE `salary_attendence_old`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `salary_bonus`
--
ALTER TABLE `salary_bonus`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `salary_demo`
--
ALTER TABLE `salary_demo`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `salary_holy_day`
--
ALTER TABLE `salary_holy_day`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `salary_info`
--
ALTER TABLE `salary_info`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `salary_info_kawsar`
--
ALTER TABLE `salary_info_kawsar`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `salary_months`
--
ALTER TABLE `salary_months`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sales_base_area`
--
ALTER TABLE `sales_base_area`
  ADD PRIMARY KEY (`BASE_AREA_CODE`),
  ADD KEY `AREA_CODE` (`BASE_AREA_CODE`),
  ADD KEY `U_ID` (`U_ID`);

--
-- Indexes for table `sales_commission_agent`
--
ALTER TABLE `sales_commission_agent`
  ADD PRIMARY KEY (`ca_id`);

--
-- Indexes for table `sales_depot_price`
--
ALTER TABLE `sales_depot_price`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `Sales_force_management`
--
ALTER TABLE `Sales_force_management`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sales_invoice`
--
ALTER TABLE `sales_invoice`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sales_price_dealer`
--
ALTER TABLE `sales_price_dealer`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sales_price_dealer_type`
--
ALTER TABLE `sales_price_dealer_type`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sales_price_warehouse`
--
ALTER TABLE `sales_price_warehouse`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `warehouse_id` (`warehouse_id`,`item_id`);

--
-- Indexes for table `sales_price_warehouse_updump`
--
ALTER TABLE `sales_price_warehouse_updump`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `warehouse_id` (`warehouse_id`,`item_id`);

--
-- Indexes for table `sales_return_type`
--
ALTER TABLE `sales_return_type`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sales_target`
--
ALTER TABLE `sales_target`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sales_type`
--
ALTER TABLE `sales_type`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sale_chalan_bill`
--
ALTER TABLE `sale_chalan_bill`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sale_do_chalan`
--
ALTER TABLE `sale_do_chalan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sale_do_chalan_05`
--
ALTER TABLE `sale_do_chalan_05`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sale_do_chalan_051025`
--
ALTER TABLE `sale_do_chalan_051025`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sale_do_chalan_051025main`
--
ALTER TABLE `sale_do_chalan_051025main`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sale_do_chalan_220525`
--
ALTER TABLE `sale_do_chalan_220525`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sale_do_chalan_261124`
--
ALTER TABLE `sale_do_chalan_261124`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sale_do_chalan_270125`
--
ALTER TABLE `sale_do_chalan_270125`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sale_do_chalan_281224`
--
ALTER TABLE `sale_do_chalan_281224`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sale_do_chalan_delete_log`
--
ALTER TABLE `sale_do_chalan_delete_log`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sale_do_details`
--
ALTER TABLE `sale_do_details`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sale_do_details_220525`
--
ALTER TABLE `sale_do_details_220525`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sale_do_details_241124`
--
ALTER TABLE `sale_do_details_241124`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sale_do_details_270125`
--
ALTER TABLE `sale_do_details_270125`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sale_do_details_delete_log`
--
ALTER TABLE `sale_do_details_delete_log`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sale_do_details_foreign`
--
ALTER TABLE `sale_do_details_foreign`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sale_do_master`
--
ALTER TABLE `sale_do_master`
  ADD PRIMARY KEY (`do_no`);

--
-- Indexes for table `sale_do_master_05`
--
ALTER TABLE `sale_do_master_05`
  ADD PRIMARY KEY (`do_no`);

--
-- Indexes for table `sale_do_master_051025`
--
ALTER TABLE `sale_do_master_051025`
  ADD PRIMARY KEY (`do_no`);

--
-- Indexes for table `sale_do_master_220525`
--
ALTER TABLE `sale_do_master_220525`
  ADD PRIMARY KEY (`do_no`);

--
-- Indexes for table `sale_do_master_241124`
--
ALTER TABLE `sale_do_master_241124`
  ADD PRIMARY KEY (`do_no`);

--
-- Indexes for table `sale_do_master_foreign`
--
ALTER TABLE `sale_do_master_foreign`
  ADD PRIMARY KEY (`do_no`),
  ADD UNIQUE KEY `do_no` (`do_no`),
  ADD UNIQUE KEY `year` (`year`,`job_id`);

--
-- Indexes for table `sale_exp_category`
--
ALTER TABLE `sale_exp_category`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sale_exp_details`
--
ALTER TABLE `sale_exp_details`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sale_exp_master`
--
ALTER TABLE `sale_exp_master`
  ADD PRIMARY KEY (`exp_id`);

--
-- Indexes for table `sale_exp_type`
--
ALTER TABLE `sale_exp_type`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sale_gift_offer`
--
ALTER TABLE `sale_gift_offer`
  ADD PRIMARY KEY (`id`),
  ADD KEY `group_for` (`group_for`,`item_id`,`start_date`,`end_date`);

--
-- Indexes for table `sale_other_details`
--
ALTER TABLE `sale_other_details`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sale_other_master`
--
ALTER TABLE `sale_other_master`
  ADD PRIMARY KEY (`do_no`);

--
-- Indexes for table `sale_pos_details`
--
ALTER TABLE `sale_pos_details`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sale_pos_details20230922`
--
ALTER TABLE `sale_pos_details20230922`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sale_pos_master`
--
ALTER TABLE `sale_pos_master`
  ADD PRIMARY KEY (`pos_id`);

--
-- Indexes for table `sale_pos_master20230922`
--
ALTER TABLE `sale_pos_master20230922`
  ADD PRIMARY KEY (`pos_id`);

--
-- Indexes for table `sale_requisition_details`
--
ALTER TABLE `sale_requisition_details`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sale_requisition_master`
--
ALTER TABLE `sale_requisition_master`
  ADD PRIMARY KEY (`do_no`),
  ADD UNIQUE KEY `do_no` (`do_no`);

--
-- Indexes for table `sale_return_details`
--
ALTER TABLE `sale_return_details`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sale_return_master`
--
ALTER TABLE `sale_return_master`
  ADD PRIMARY KEY (`sr_no`);

--
-- Indexes for table `sale_return_master_300323`
--
ALTER TABLE `sale_return_master_300323`
  ADD PRIMARY KEY (`do_no`);

--
-- Indexes for table `sale_target_setup`
--
ALTER TABLE `sale_target_setup`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `schedule_setup_new`
--
ALTER TABLE `schedule_setup_new`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `scheme_code`
--
ALTER TABLE `scheme_code`
  ADD PRIMARY KEY (`sch_code`);

--
-- Indexes for table `secondary_journal`
--
ALTER TABLE `secondary_journal`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `secondary_journal_010225`
--
ALTER TABLE `secondary_journal_010225`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `secondary_journal_050325`
--
ALTER TABLE `secondary_journal_050325`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `secondary_journal_06_01_25`
--
ALTER TABLE `secondary_journal_06_01_25`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `secondary_journal_060725`
--
ALTER TABLE `secondary_journal_060725`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `secondary_journal_070125`
--
ALTER TABLE `secondary_journal_070125`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `secondary_journal_18_01_25`
--
ALTER TABLE `secondary_journal_18_01_25`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `secondary_journal_100325`
--
ALTER TABLE `secondary_journal_100325`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `secondary_journal_101224`
--
ALTER TABLE `secondary_journal_101224`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `secondary_journal_220325`
--
ALTER TABLE `secondary_journal_220325`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `secondary_journal_250825`
--
ALTER TABLE `secondary_journal_250825`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `secondary_journal_261124`
--
ALTER TABLE `secondary_journal_261124`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `secondary_journal_261224`
--
ALTER TABLE `secondary_journal_261224`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `secondary_journal_270125`
--
ALTER TABLE `secondary_journal_270125`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `secondary_journal_270825`
--
ALTER TABLE `secondary_journal_270825`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `secondary_journal_20250102`
--
ALTER TABLE `secondary_journal_20250102`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `secondary_journal_old`
--
ALTER TABLE `secondary_journal_old`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `service_customer`
--
ALTER TABLE `service_customer`
  ADD PRIMARY KEY (`customer_id`);

--
-- Indexes for table `sr_loan`
--
ALTER TABLE `sr_loan`
  ADD PRIMARY KEY (`sr_loan_id`);

--
-- Indexes for table `sr_loan04_06_24`
--
ALTER TABLE `sr_loan04_06_24`
  ADD PRIMARY KEY (`sr_loan_id`);

--
-- Indexes for table `sr_loan_061025`
--
ALTER TABLE `sr_loan_061025`
  ADD PRIMARY KEY (`sr_loan_id`);

--
-- Indexes for table `sr_loan_101025`
--
ALTER TABLE `sr_loan_101025`
  ADD PRIMARY KEY (`sr_loan_id`);

--
-- Indexes for table `sr_loan_return`
--
ALTER TABLE `sr_loan_return`
  ADD PRIMARY KEY (`sr_loan_id`);

--
-- Indexes for table `sr_loan_return_070325`
--
ALTER TABLE `sr_loan_return_070325`
  ADD PRIMARY KEY (`sr_loan_id`);

--
-- Indexes for table `sr_loan_return_101025`
--
ALTER TABLE `sr_loan_return_101025`
  ADD PRIMARY KEY (`sr_loan_id`);

--
-- Indexes for table `sr_token`
--
ALTER TABLE `sr_token`
  ADD PRIMARY KEY (`sr_id`),
  ADD UNIQUE KEY `serial_number` (`serial_number`,`token_year`);

--
-- Indexes for table `sr_token_051025`
--
ALTER TABLE `sr_token_051025`
  ADD PRIMARY KEY (`sr_id`),
  ADD UNIQUE KEY `serial_number` (`serial_number`,`token_year`);

--
-- Indexes for table `sr_token_091224`
--
ALTER TABLE `sr_token_091224`
  ADD PRIMARY KEY (`sr_id`),
  ADD UNIQUE KEY `serial_number` (`serial_number`);

--
-- Indexes for table `sr_token_130125`
--
ALTER TABLE `sr_token_130125`
  ADD PRIMARY KEY (`sr_id`),
  ADD UNIQUE KEY `serial_number` (`serial_number`);

--
-- Indexes for table `sr_token_160225`
--
ALTER TABLE `sr_token_160225`
  ADD PRIMARY KEY (`sr_id`),
  ADD UNIQUE KEY `serial_number` (`serial_number`);

--
-- Indexes for table `sr_token_160425`
--
ALTER TABLE `sr_token_160425`
  ADD PRIMARY KEY (`sr_id`),
  ADD UNIQUE KEY `serial_number` (`serial_number`);

--
-- Indexes for table `sr_token_170525`
--
ALTER TABLE `sr_token_170525`
  ADD PRIMARY KEY (`sr_id`),
  ADD UNIQUE KEY `serial_number` (`serial_number`,`token_year`);

--
-- Indexes for table `sr_token_190525`
--
ALTER TABLE `sr_token_190525`
  ADD PRIMARY KEY (`sr_id`),
  ADD UNIQUE KEY `serial_number` (`serial_number`,`token_year`);

--
-- Indexes for table `sr_token_300425`
--
ALTER TABLE `sr_token_300425`
  ADD PRIMARY KEY (`sr_id`),
  ADD UNIQUE KEY `serial_number` (`serial_number`,`token_year`);

--
-- Indexes for table `sr_token_delete_log`
--
ALTER TABLE `sr_token_delete_log`
  ADD PRIMARY KEY (`sr_id`),
  ADD UNIQUE KEY `serial_number` (`serial_number`,`token_year`);

--
-- Indexes for table `ss_config`
--
ALTER TABLE `ss_config`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `route_id` (`id`),
  ADD KEY `AREA_CODE` (`id`),
  ADD KEY `id` (`id`);

--
-- Indexes for table `ss_do_chalan`
--
ALTER TABLE `ss_do_chalan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `chalan_date` (`chalan_date`),
  ADD KEY `do_no` (`do_no`),
  ADD KEY `chalan_no` (`chalan_no`);

--
-- Indexes for table `ss_do_details`
--
ALTER TABLE `ss_do_details`
  ADD PRIMARY KEY (`id`),
  ADD KEY `do_no` (`do_no`),
  ADD KEY `do_date` (`do_date`);

--
-- Indexes for table `ss_do_master`
--
ALTER TABLE `ss_do_master`
  ADD PRIMARY KEY (`do_no`);

--
-- Indexes for table `ss_do_master_old`
--
ALTER TABLE `ss_do_master_old`
  ADD PRIMARY KEY (`do_no`);

--
-- Indexes for table `ss_gift_offer`
--
ALTER TABLE `ss_gift_offer`
  ADD PRIMARY KEY (`id`),
  ADD KEY `group_for` (`group_for`,`item_id`,`start_date`,`end_date`);

--
-- Indexes for table `ss_issue_details`
--
ALTER TABLE `ss_issue_details`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `ss_issue_master`
--
ALTER TABLE `ss_issue_master`
  ADD PRIMARY KEY (`oi_no`);

--
-- Indexes for table `ss_journal_item`
--
ALTER TABLE `ss_journal_item`
  ADD PRIMARY KEY (`id`),
  ADD KEY `ji_date` (`ji_date`),
  ADD KEY `tr_from` (`tr_from`),
  ADD KEY `warehouse_id` (`warehouse_id`);

--
-- Indexes for table `ss_location_log`
--
ALTER TABLE `ss_location_log`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `ss_market`
--
ALTER TABLE `ss_market`
  ADD PRIMARY KEY (`market_id`),
  ADD UNIQUE KEY `route_id` (`market_id`),
  ADD KEY `AREA_CODE` (`market_id`);

--
-- Indexes for table `ss_receive_details`
--
ALTER TABLE `ss_receive_details`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `ss_receive_master`
--
ALTER TABLE `ss_receive_master`
  ADD PRIMARY KEY (`or_no`);

--
-- Indexes for table `ss_route`
--
ALTER TABLE `ss_route`
  ADD PRIMARY KEY (`route_id`),
  ADD UNIQUE KEY `route_id` (`route_id`),
  ADD KEY `AREA_CODE` (`route_id`);

--
-- Indexes for table `ss_schedule`
--
ALTER TABLE `ss_schedule`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `ss_shop`
--
ALTER TABLE `ss_shop`
  ADD PRIMARY KEY (`dealer_code`),
  ADD UNIQUE KEY `dealer_code` (`dealer_code`);

--
-- Indexes for table `ss_target_ratio`
--
ALTER TABLE `ss_target_ratio`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `ss_target_upload`
--
ALTER TABLE `ss_target_upload`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `ss_user`
--
ALTER TABLE `ss_user`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `user_id` (`user_id`);

--
-- Indexes for table `ss_user_dsr`
--
ALTER TABLE `ss_user_dsr`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `user_id` (`user_id`);

--
-- Indexes for table `ss_user_log`
--
ALTER TABLE `ss_user_log`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `ss_user_old`
--
ALTER TABLE `ss_user_old`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `user_id` (`user_id`);

--
-- Indexes for table `stock_price_type`
--
ALTER TABLE `stock_price_type`
  ADD PRIMARY KEY (`id`),
  ADD KEY `ACTION_TYPE_CODE` (`id`);

--
-- Indexes for table `stu_course`
--
ALTER TABLE `stu_course`
  ADD PRIMARY KEY (`item_id`);

--
-- Indexes for table `stu_course_category`
--
ALTER TABLE `stu_course_category`
  ADD PRIMARY KEY (`group_id`);

--
-- Indexes for table `stu_course_register`
--
ALTER TABLE `stu_course_register`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `stu_student_info`
--
ALTER TABLE `stu_student_info`
  ADD PRIMARY KEY (`customer_id`);

--
-- Indexes for table `sub_class`
--
ALTER TABLE `sub_class`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sub_ledger`
--
ALTER TABLE `sub_ledger`
  ADD PRIMARY KEY (`sub_ledger_id`);

--
-- Indexes for table `sub_ledger_100325`
--
ALTER TABLE `sub_ledger_100325`
  ADD PRIMARY KEY (`sub_ledger_id`);

--
-- Indexes for table `sub_region`
--
ALTER TABLE `sub_region`
  ADD PRIMARY KEY (`SUB_REGION_CODE`),
  ADD UNIQUE KEY `ZONE_NAME` (`SUB_REGION_NAME`),
  ADD KEY `U_ID` (`U_ID`),
  ADD KEY `ZONE_CODE` (`SUB_REGION_CODE`);

--
-- Indexes for table `sub_sub_ledger`
--
ALTER TABLE `sub_sub_ledger`
  ADD PRIMARY KEY (`sub_sub_ledger_id`);

--
-- Indexes for table `sub_sub_ledger_100325`
--
ALTER TABLE `sub_sub_ledger_100325`
  ADD PRIMARY KEY (`sub_sub_ledger_id`);

--
-- Indexes for table `system_acc_config`
--
ALTER TABLE `system_acc_config`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `system_acc_lock_details`
--
ALTER TABLE `system_acc_lock_details`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `system_acc_lock_master`
--
ALTER TABLE `system_acc_lock_master`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `system_cr_dr_check_details`
--
ALTER TABLE `system_cr_dr_check_details`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `system_cr_dr_check_master`
--
ALTER TABLE `system_cr_dr_check_master`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `system_finance_config`
--
ALTER TABLE `system_finance_config`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `system_finance_lock_details`
--
ALTER TABLE `system_finance_lock_details`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `system_finance_lock_master`
--
ALTER TABLE `system_finance_lock_master`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `system_stock_config`
--
ALTER TABLE `system_stock_config`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `system_stock_lock_details`
--
ALTER TABLE `system_stock_lock_details`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `system_stock_lock_master`
--
ALTER TABLE `system_stock_lock_master`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tada`
--
ALTER TABLE `tada`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `task_assign_master`
--
ALTER TABLE `task_assign_master`
  ADD PRIMARY KEY (`task_no`);

--
-- Indexes for table `task_issue`
--
ALTER TABLE `task_issue`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `task_list`
--
ALTER TABLE `task_list`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `task_manage`
--
ALTER TABLE `task_manage`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `teams`
--
ALTER TABLE `teams`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tenor_days`
--
ALTER TABLE `tenor_days`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `terms_condition_setup`
--
ALTER TABLE `terms_condition_setup`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tools`
--
ALTER TABLE `tools`
  ADD PRIMARY KEY (`driver_id`);

--
-- Indexes for table `tool_maintenance`
--
ALTER TABLE `tool_maintenance`
  ADD PRIMARY KEY (`expense_no`);

--
-- Indexes for table `tool_maintenance_detail`
--
ALTER TABLE `tool_maintenance_detail`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id` (`id`);

--
-- Indexes for table `training_detail`
--
ALTER TABLE `training_detail`
  ADD PRIMARY KEY (`TRAINING_D_ID`),
  ADD UNIQUE KEY `EDUCATION_D_ID` (`TRAINING_D_ID`),
  ADD KEY `EDUCATION_M_ID` (`TRAINING_M_ID`),
  ADD KEY `U_ID` (`U_ID`);

--
-- Indexes for table `transfer_detail`
--
ALTER TABLE `transfer_detail`
  ADD PRIMARY KEY (`TRANSFER_D_ID`),
  ADD UNIQUE KEY `TRAINING_D_ID` (`TRANSFER_D_ID`),
  ADD KEY `TRAINING_M_ID` (`TRANSFER_M_ID`),
  ADD KEY `U_ID` (`U_ID`);

--
-- Indexes for table `transport_company`
--
ALTER TABLE `transport_company`
  ADD PRIMARY KEY (`company_id`);

--
-- Indexes for table `transport_company_type`
--
ALTER TABLE `transport_company_type`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `unit_management`
--
ALTER TABLE `unit_management`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unit_name` (`unit_name`);

--
-- Indexes for table `unit_officer`
--
ALTER TABLE `unit_officer`
  ADD PRIMARY KEY (`emp_id`);

--
-- Indexes for table `university`
--
ALTER TABLE `university`
  ADD PRIMARY KEY (`UNIVERSITY_CODE`),
  ADD KEY `U_ID` (`U_ID`),
  ADD KEY `UNIVERSITY_CODE` (`UNIVERSITY_CODE`);

--
-- Indexes for table `users_basic_permission`
--
ALTER TABLE `users_basic_permission`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `id` (`id`);

--
-- Indexes for table `user_action_log`
--
ALTER TABLE `user_action_log`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user_activity_control`
--
ALTER TABLE `user_activity_control`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `page_title` (`page_title`,`page_name`),
  ADD UNIQUE KEY `page_name` (`page_name`);

--
-- Indexes for table `user_activity_log`
--
ALTER TABLE `user_activity_log`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user_activity_management`
--
ALTER TABLE `user_activity_management`
  ADD PRIMARY KEY (`user_id`);

--
-- Indexes for table `user_activity_management_110925`
--
ALTER TABLE `user_activity_management_110925`
  ADD PRIMARY KEY (`user_id`);

--
-- Indexes for table `user_activity_management_290625`
--
ALTER TABLE `user_activity_management_290625`
  ADD PRIMARY KEY (`user_id`);

--
-- Indexes for table `user_cookie_log`
--
ALTER TABLE `user_cookie_log`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user_feature_manage`
--
ALTER TABLE `user_feature_manage`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user_feature_manage_backup`
--
ALTER TABLE `user_feature_manage_backup`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user_group`
--
ALTER TABLE `user_group`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user_management`
--
ALTER TABLE `user_management`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user_module_define`
--
ALTER TABLE `user_module_define`
  ADD PRIMARY KEY (`ge_id`);

--
-- Indexes for table `user_module_manage`
--
ALTER TABLE `user_module_manage`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user_module_order_list`
--
ALTER TABLE `user_module_order_list`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user_page_managbackup`
--
ALTER TABLE `user_page_managbackup`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user_page_manage`
--
ALTER TABLE `user_page_manage`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user_productivity`
--
ALTER TABLE `user_productivity`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user_roll_activity`
--
ALTER TABLE `user_roll_activity`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user_type`
--
ALTER TABLE `user_type`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `values_detail`
--
ALTER TABLE `values_detail`
  ADD PRIMARY KEY (`VALUES_D_ID`),
  ADD UNIQUE KEY `DEMOTION_D_ID` (`VALUES_D_ID`),
  ADD KEY `DEMOTION_M_ID` (`VALUES_M_ID`),
  ADD KEY `U_ID` (`U_ID`);

--
-- Indexes for table `vehicle_documents`
--
ALTER TABLE `vehicle_documents`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `vehicle_doc_type`
--
ALTER TABLE `vehicle_doc_type`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `vehicle_info`
--
ALTER TABLE `vehicle_info`
  ADD PRIMARY KEY (`vehicle_id`);

--
-- Indexes for table `vehicle_log_book`
--
ALTER TABLE `vehicle_log_book`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `vehicle_recurring_period`
--
ALTER TABLE `vehicle_recurring_period`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `vehicle_requisition`
--
ALTER TABLE `vehicle_requisition`
  ADD PRIMARY KEY (`req_no`);

--
-- Indexes for table `vehicle_type`
--
ALTER TABLE `vehicle_type`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `vehicle_vendor`
--
ALTER TABLE `vehicle_vendor`
  ADD PRIMARY KEY (`vendor_id`);

--
-- Indexes for table `vendor`
--
ALTER TABLE `vendor`
  ADD PRIMARY KEY (`vendor_id`);

--
-- Indexes for table `vendor_category`
--
ALTER TABLE `vendor_category`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `vendor_foreign`
--
ALTER TABLE `vendor_foreign`
  ADD PRIMARY KEY (`vendor_id`);

--
-- Indexes for table `vendor_message`
--
ALTER TABLE `vendor_message`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `vendor_notice`
--
ALTER TABLE `vendor_notice`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `vendor_type`
--
ALTER TABLE `vendor_type`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `voucher_approval_matrix`
--
ALTER TABLE `voucher_approval_matrix`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `voucher_config`
--
ALTER TABLE `voucher_config`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `voucher_config_backup_omar_13_08_21`
--
ALTER TABLE `voucher_config_backup_omar_13_08_21`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `warehouse`
--
ALTER TABLE `warehouse`
  ADD PRIMARY KEY (`warehouse_id`),
  ADD UNIQUE KEY `warehouse_name` (`warehouse_name`);

--
-- Indexes for table `warehouse_081025`
--
ALTER TABLE `warehouse_081025`
  ADD PRIMARY KEY (`warehouse_id`),
  ADD UNIQUE KEY `warehouse_name` (`warehouse_name`);

--
-- Indexes for table `warehouse_black_tea_other_receive`
--
ALTER TABLE `warehouse_black_tea_other_receive`
  ADD PRIMARY KEY (`or_no`);

--
-- Indexes for table `warehouse_black_tea_other_receive_detail`
--
ALTER TABLE `warehouse_black_tea_other_receive_detail`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `warehouse_damage_receive`
--
ALTER TABLE `warehouse_damage_receive`
  ADD PRIMARY KEY (`or_no`);

--
-- Indexes for table `warehouse_damage_receive_detail`
--
ALTER TABLE `warehouse_damage_receive_detail`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `warehouse_define`
--
ALTER TABLE `warehouse_define`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `warehouse_other_issue`
--
ALTER TABLE `warehouse_other_issue`
  ADD PRIMARY KEY (`oi_no`);

--
-- Indexes for table `warehouse_other_issue_310725`
--
ALTER TABLE `warehouse_other_issue_310725`
  ADD PRIMARY KEY (`oi_no`);

--
-- Indexes for table `warehouse_other_issue_detail`
--
ALTER TABLE `warehouse_other_issue_detail`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `warehouse_other_issue_detail_060725`
--
ALTER TABLE `warehouse_other_issue_detail_060725`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `warehouse_other_issue_detail_210725`
--
ALTER TABLE `warehouse_other_issue_detail_210725`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `warehouse_other_issue_detail_300825`
--
ALTER TABLE `warehouse_other_issue_detail_300825`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `warehouse_other_issue_detail_310725`
--
ALTER TABLE `warehouse_other_issue_detail_310725`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `warehouse_other_receive`
--
ALTER TABLE `warehouse_other_receive`
  ADD PRIMARY KEY (`or_no`),
  ADD UNIQUE KEY `receipt_number` (`receipt_number`,`rec_year`);

--
-- Indexes for table `warehouse_other_received_master`
--
ALTER TABLE `warehouse_other_received_master`
  ADD PRIMARY KEY (`oi_no`);

--
-- Indexes for table `warehouse_other_received_master_details`
--
ALTER TABLE `warehouse_other_received_master_details`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `warehouse_other_receive_0501`
--
ALTER TABLE `warehouse_other_receive_0501`
  ADD PRIMARY KEY (`or_no`),
  ADD UNIQUE KEY `receipt_number` (`receipt_number`,`rec_year`);

--
-- Indexes for table `warehouse_other_receive_051025`
--
ALTER TABLE `warehouse_other_receive_051025`
  ADD PRIMARY KEY (`or_no`),
  ADD UNIQUE KEY `receipt_number` (`receipt_number`,`rec_year`);

--
-- Indexes for table `warehouse_other_receive_051025_main`
--
ALTER TABLE `warehouse_other_receive_051025_main`
  ADD PRIMARY KEY (`or_no`),
  ADD UNIQUE KEY `receipt_number` (`receipt_number`,`rec_year`);

--
-- Indexes for table `warehouse_other_receive_130125`
--
ALTER TABLE `warehouse_other_receive_130125`
  ADD PRIMARY KEY (`or_no`);

--
-- Indexes for table `warehouse_other_receive_160225`
--
ALTER TABLE `warehouse_other_receive_160225`
  ADD PRIMARY KEY (`or_no`);

--
-- Indexes for table `warehouse_other_receive_190525`
--
ALTER TABLE `warehouse_other_receive_190525`
  ADD PRIMARY KEY (`or_no`),
  ADD UNIQUE KEY `receipt_number` (`receipt_number`,`rec_year`);

--
-- Indexes for table `warehouse_other_receive_300425`
--
ALTER TABLE `warehouse_other_receive_300425`
  ADD PRIMARY KEY (`or_no`),
  ADD UNIQUE KEY `receipt_number` (`receipt_number`,`rec_year`);

--
-- Indexes for table `warehouse_other_receive_delete_log`
--
ALTER TABLE `warehouse_other_receive_delete_log`
  ADD PRIMARY KEY (`or_no`),
  ADD UNIQUE KEY `receipt_number` (`receipt_number`,`rec_year`);

--
-- Indexes for table `warehouse_other_receive_detail`
--
ALTER TABLE `warehouse_other_receive_detail`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `warehouse_other_receive_detail_130125`
--
ALTER TABLE `warehouse_other_receive_detail_130125`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `warehouse_other_receive_detail_160225`
--
ALTER TABLE `warehouse_other_receive_detail_160225`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `warehouse_other_receive_detail_300425`
--
ALTER TABLE `warehouse_other_receive_detail_300425`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `warehouse_other_receive_detail_delete_log`
--
ALTER TABLE `warehouse_other_receive_detail_delete_log`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `warehouse_section`
--
ALTER TABLE `warehouse_section`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `warehouse_transfer_detail`
--
ALTER TABLE `warehouse_transfer_detail`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `warehouse_transfer_master`
--
ALTER TABLE `warehouse_transfer_master`
  ADD PRIMARY KEY (`pi_no`);

--
-- Indexes for table `zon`
--
ALTER TABLE `zon`
  ADD PRIMARY KEY (`ZONE_CODE`),
  ADD UNIQUE KEY `ZONE_NAME` (`ZONE_NAME`),
  ADD KEY `U_ID` (`U_ID`),
  ADD KEY `ZONE_CODE` (`ZONE_CODE`);

--
-- Indexes for table `zonal_incharge`
--
ALTER TABLE `zonal_incharge`
  ADD PRIMARY KEY (`emp_id`);

--
-- Indexes for table `zonal_manager`
--
ALTER TABLE `zonal_manager`
  ADD PRIMARY KEY (`emp_id`);

--
-- Indexes for table `zon_171225`
--
ALTER TABLE `zon_171225`
  ADD PRIMARY KEY (`ZONE_CODE`),
  ADD UNIQUE KEY `ZONE_NAME` (`ZONE_NAME`),
  ADD KEY `U_ID` (`U_ID`),
  ADD KEY `ZONE_CODE` (`ZONE_CODE`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `accounts_ledger`
--
ALTER TABLE `accounts_ledger`
  MODIFY `ledger_id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41170010002;

--
-- AUTO_INCREMENT for table `accounts_ledger_100325`
--
ALTER TABLE `accounts_ledger_100325`
  MODIFY `ledger_id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41130510010;

--
-- AUTO_INCREMENT for table `accounts_ledger_101025`
--
ALTER TABLE `accounts_ledger_101025`
  MODIFY `ledger_id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41170010002;

--
-- AUTO_INCREMENT for table `accounts_ledger_101224`
--
ALTER TABLE `accounts_ledger_101224`
  MODIFY `ledger_id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41130510011;

--
-- AUTO_INCREMENT for table `accounts_ledger_111025`
--
ALTER TABLE `accounts_ledger_111025`
  MODIFY `ledger_id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41170010002;

--
-- AUTO_INCREMENT for table `accounts_ledger_261224`
--
ALTER TABLE `accounts_ledger_261224`
  MODIFY `ledger_id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41130510010;

--
-- AUTO_INCREMENT for table `accounts_ledger_delete_log`
--
ALTER TABLE `accounts_ledger_delete_log`
  MODIFY `ledger_id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41130110005;

--
-- AUTO_INCREMENT for table `accounts_ledger_dump`
--
ALTER TABLE `accounts_ledger_dump`
  MODIFY `ledger_id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=42500102;

--
-- AUTO_INCREMENT for table `accounts_ledger_tecno`
--
ALTER TABLE `accounts_ledger_tecno`
  MODIFY `ledger_id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4020500007;

--
-- AUTO_INCREMENT for table `accounts_notes`
--
ALTER TABLE `accounts_notes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT for table `acc_bill_type`
--
ALTER TABLE `acc_bill_type`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `acc_class`
--
ALTER TABLE `acc_class`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5000001;

--
-- AUTO_INCREMENT for table `acc_class_tecno`
--
ALTER TABLE `acc_class_tecno`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5000001;

--
-- AUTO_INCREMENT for table `acc_ledger`
--
ALTER TABLE `acc_ledger`
  MODIFY `ledger_id` bigint(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `acc_reference`
--
ALTER TABLE `acc_reference`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=228;

--
-- AUTO_INCREMENT for table `acc_sub_class`
--
ALTER TABLE `acc_sub_class`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4202;

--
-- AUTO_INCREMENT for table `acc_sub_class_100325`
--
ALTER TABLE `acc_sub_class_100325`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=42;

--
-- AUTO_INCREMENT for table `acc_sub_class_tecno`
--
ALTER TABLE `acc_sub_class_tecno`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5700001;

--
-- AUTO_INCREMENT for table `acc_sub_sub_class`
--
ALTER TABLE `acc_sub_sub_class`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4297;

--
-- AUTO_INCREMENT for table `acc_sub_sub_class_100325`
--
ALTER TABLE `acc_sub_sub_class_100325`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4116;

--
-- AUTO_INCREMENT for table `activation`
--
ALTER TABLE `activation`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `activity_manage`
--
ALTER TABLE `activity_manage`
  MODIFY `id` int(8) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `adjustment_invoice`
--
ALTER TABLE `adjustment_invoice`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `admin_action_detail_new`
--
ALTER TABLE `admin_action_detail_new`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=42;

--
-- AUTO_INCREMENT for table `agent_type`
--
ALTER TABLE `agent_type`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `amount_config`
--
ALTER TABLE `amount_config`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `amount_lock_details`
--
ALTER TABLE `amount_lock_details`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `amount_lock_master`
--
ALTER TABLE `amount_lock_master`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `appoinment`
--
ALTER TABLE `appoinment`
  MODIFY `appoinment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `approver_notes`
--
ALTER TABLE `approver_notes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1077;

--
-- AUTO_INCREMENT for table `area`
--
ALTER TABLE `area`
  MODIFY `AREA_CODE` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=103;

--
-- AUTO_INCREMENT for table `area_171225`
--
ALTER TABLE `area_171225`
  MODIFY `AREA_CODE` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=103;

--
-- AUTO_INCREMENT for table `asset_area`
--
ALTER TABLE `asset_area`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `asset_register`
--
ALTER TABLE `asset_register`
  MODIFY `id` int(8) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `attendance_delete_log`
--
ALTER TABLE `attendance_delete_log`
  MODIFY `sl` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `bag_loan`
--
ALTER TABLE `bag_loan`
  MODIFY `sr_loan_id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=84;

--
-- AUTO_INCREMENT for table `bag_loan_030325`
--
ALTER TABLE `bag_loan_030325`
  MODIFY `sr_loan_id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=62;

--
-- AUTO_INCREMENT for table `bag_loan_061025`
--
ALTER TABLE `bag_loan_061025`
  MODIFY `sr_loan_id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=80;

--
-- AUTO_INCREMENT for table `bank_group`
--
ALTER TABLE `bank_group`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `bank_type`
--
ALTER TABLE `bank_type`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `base_market`
--
ALTER TABLE `base_market`
  MODIFY `BASE_MARKET_CODE` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=241;

--
-- AUTO_INCREMENT for table `batch_by_product`
--
ALTER TABLE `batch_by_product`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=57;

--
-- AUTO_INCREMENT for table `batch_factory_overhead`
--
ALTER TABLE `batch_factory_overhead`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=630;

--
-- AUTO_INCREMENT for table `batch_master`
--
ALTER TABLE `batch_master`
  MODIFY `batch_no` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2310010115;

--
-- AUTO_INCREMENT for table `batch_raw_material`
--
ALTER TABLE `batch_raw_material`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=368;

--
-- AUTO_INCREMENT for table `bills`
--
ALTER TABLE `bills`
  MODIFY `bills_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `bill_assign`
--
ALTER TABLE `bill_assign`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=73;

--
-- AUTO_INCREMENT for table `bill_details`
--
ALTER TABLE `bill_details`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=445;

--
-- AUTO_INCREMENT for table `bill_info`
--
ALTER TABLE `bill_info`
  MODIFY `bill_no` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=791;

--
-- AUTO_INCREMENT for table `bill_register`
--
ALTER TABLE `bill_register`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `bill_register_detail`
--
ALTER TABLE `bill_register_detail`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `bom_by_product`
--
ALTER TABLE `bom_by_product`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT for table `bom_factory_overhead`
--
ALTER TABLE `bom_factory_overhead`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1917;

--
-- AUTO_INCREMENT for table `bom_master`
--
ALTER TABLE `bom_master`
  MODIFY `bom_no` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23020100002;

--
-- AUTO_INCREMENT for table `bom_raw_material`
--
ALTER TABLE `bom_raw_material`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=181;

--
-- AUTO_INCREMENT for table `bonus_type`
--
ALTER TABLE `bonus_type`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `booking_condition_setup`
--
ALTER TABLE `booking_condition_setup`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `broker`
--
ALTER TABLE `broker`
  MODIFY `broker_id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `broker_category`
--
ALTER TABLE `broker_category`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `broker_type`
--
ALTER TABLE `broker_type`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `budget_balance`
--
ALTER TABLE `budget_balance`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=83;

--
-- AUTO_INCREMENT for table `buyer_info`
--
ALTER TABLE `buyer_info`
  MODIFY `buyer_code` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1539;

--
-- AUTO_INCREMENT for table `case_details`
--
ALTER TABLE `case_details`
  MODIFY `case_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `case_user`
--
ALTER TABLE `case_user`
  MODIFY `user_id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `category`
--
ALTER TABLE `category`
  MODIFY `category_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `client_comm`
--
ALTER TABLE `client_comm`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `client_info`
--
ALTER TABLE `client_info`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `client_information`
--
ALTER TABLE `client_information`
  MODIFY `client_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `cnf_company_type`
--
ALTER TABLE `cnf_company_type`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `comment_list`
--
ALTER TABLE `comment_list`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- AUTO_INCREMENT for table `commercial_licence_type`
--
ALTER TABLE `commercial_licence_type`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `commission_agent`
--
ALTER TABLE `commission_agent`
  MODIFY `ca_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=217;

--
-- AUTO_INCREMENT for table `company_info`
--
ALTER TABLE `company_info`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1042;

--
-- AUTO_INCREMENT for table `config_group_class`
--
ALTER TABLE `config_group_class`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `config_template`
--
ALTER TABLE `config_template`
  MODIFY `id` int(8) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `cons_budget_major_task`
--
ALTER TABLE `cons_budget_major_task`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=72;

--
-- AUTO_INCREMENT for table `cons_budget_master`
--
ALTER TABLE `cons_budget_master`
  MODIFY `budg_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `cons_budget_material_details`
--
ALTER TABLE `cons_budget_material_details`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=56;

--
-- AUTO_INCREMENT for table `cooperative_rate`
--
ALTER TABLE `cooperative_rate`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `cost_category`
--
ALTER TABLE `cost_category`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `cost_center`
--
ALTER TABLE `cost_center`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `country`
--
ALTER TABLE `country`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=201;

--
-- AUTO_INCREMENT for table `coutra`
--
ALTER TABLE `coutra`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `crm_access_type`
--
ALTER TABLE `crm_access_type`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `crm_assign_cp`
--
ALTER TABLE `crm_assign_cp`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `crm_assign_lp`
--
ALTER TABLE `crm_assign_lp`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `crm_campaign_management`
--
ALTER TABLE `crm_campaign_management`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `crm_company_category`
--
ALTER TABLE `crm_company_category`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT for table `crm_company_group`
--
ALTER TABLE `crm_company_group`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=609;

--
-- AUTO_INCREMENT for table `crm_comunication`
--
ALTER TABLE `crm_comunication`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `crm_comunication_20220924`
--
ALTER TABLE `crm_comunication_20220924`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=768;

--
-- AUTO_INCREMENT for table `crm_com_detail`
--
ALTER TABLE `crm_com_detail`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `crm_com_detail_emp`
--
ALTER TABLE `crm_com_detail_emp`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `crm_com_detail_unassign`
--
ALTER TABLE `crm_com_detail_unassign`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=291;

--
-- AUTO_INCREMENT for table `crm_country_management`
--
ALTER TABLE `crm_country_management`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=253;

--
-- AUTO_INCREMENT for table `crm_customer_info`
--
ALTER TABLE `crm_customer_info`
  MODIFY `dealer_code` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `crm_customer_info_20220924`
--
ALTER TABLE `crm_customer_info_20220924`
  MODIFY `dealer_code` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=715;

--
-- AUTO_INCREMENT for table `crm_having_com`
--
ALTER TABLE `crm_having_com`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `crm_having_com_261122`
--
ALTER TABLE `crm_having_com_261122`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=152;

--
-- AUTO_INCREMENT for table `crm_lead_activity`
--
ALTER TABLE `crm_lead_activity`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=115;

--
-- AUTO_INCREMENT for table `crm_lead_activity_type`
--
ALTER TABLE `crm_lead_activity_type`
  MODIFY `id` int(8) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `crm_lead_contacts`
--
ALTER TABLE `crm_lead_contacts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `crm_lead_log`
--
ALTER TABLE `crm_lead_log`
  MODIFY `id` int(8) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- AUTO_INCREMENT for table `crm_lead_master`
--
ALTER TABLE `crm_lead_master`
  MODIFY `lead_no` bigint(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `crm_lead_products`
--
ALTER TABLE `crm_lead_products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `crm_lead_service_detail`
--
ALTER TABLE `crm_lead_service_detail`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `crm_lead_source`
--
ALTER TABLE `crm_lead_source`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `crm_lead_status`
--
ALTER TABLE `crm_lead_status`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `crm_lead_type`
--
ALTER TABLE `crm_lead_type`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `crm_org_contacts`
--
ALTER TABLE `crm_org_contacts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=210;

--
-- AUTO_INCREMENT for table `crm_postalcode_list`
--
ALTER TABLE `crm_postalcode_list`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1350;

--
-- AUTO_INCREMENT for table `crm_project_lead`
--
ALTER TABLE `crm_project_lead`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=49;

--
-- AUTO_INCREMENT for table `crm_project_list`
--
ALTER TABLE `crm_project_list`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `crm_project_org`
--
ALTER TABLE `crm_project_org`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=130;

--
-- AUTO_INCREMENT for table `crm_property_list`
--
ALTER TABLE `crm_property_list`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `crm_roll_assign`
--
ALTER TABLE `crm_roll_assign`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `crm_roll_assign_261122`
--
ALTER TABLE `crm_roll_assign_261122`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=153;

--
-- AUTO_INCREMENT for table `crm_roll_type`
--
ALTER TABLE `crm_roll_type`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `crm_service`
--
ALTER TABLE `crm_service`
  MODIFY `service_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `crm_service_261122`
--
ALTER TABLE `crm_service_261122`
  MODIFY `service_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `crm_task_purpose`
--
ALTER TABLE `crm_task_purpose`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `crm_type_of_lead`
--
ALTER TABLE `crm_type_of_lead`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `customer`
--
ALTER TABLE `customer`
  MODIFY `customer_id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `customer_message`
--
ALTER TABLE `customer_message`
  MODIFY `id` int(8) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `customer_notice`
--
ALTER TABLE `customer_notice`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `daily_action_plan_details`
--
ALTER TABLE `daily_action_plan_details`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `daily_action_plan_master`
--
ALTER TABLE `daily_action_plan_master`
  MODIFY `d_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `daily_plan_details`
--
ALTER TABLE `daily_plan_details`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=174;

--
-- AUTO_INCREMENT for table `daily_plan_master`
--
ALTER TABLE `daily_plan_master`
  MODIFY `d_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=82;

--
-- AUTO_INCREMENT for table `daily_progress`
--
ALTER TABLE `daily_progress`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `daily_progress_details`
--
ALTER TABLE `daily_progress_details`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1582;

--
-- AUTO_INCREMENT for table `daily_progress_master`
--
ALTER TABLE `daily_progress_master`
  MODIFY `d_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=267;

--
-- AUTO_INCREMENT for table `daily_progress_setup`
--
ALTER TABLE `daily_progress_setup`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=56;

--
-- AUTO_INCREMENT for table `daily_transaction`
--
ALTER TABLE `daily_transaction`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `damage_cause`
--
ALTER TABLE `damage_cause`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `database_info`
--
ALTER TABLE `database_info`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1042;

--
-- AUTO_INCREMENT for table `dealer_group`
--
ALTER TABLE `dealer_group`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=131;

--
-- AUTO_INCREMENT for table `dealer_info`
--
ALTER TABLE `dealer_info`
  MODIFY `dealer_code` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1479;

--
-- AUTO_INCREMENT for table `dealer_info_171225`
--
ALTER TABLE `dealer_info_171225`
  MODIFY `dealer_code` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1468;

--
-- AUTO_INCREMENT for table `dealer_info_261224`
--
ALTER TABLE `dealer_info_261224`
  MODIFY `dealer_code` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1316;

--
-- AUTO_INCREMENT for table `dealer_info_foreign`
--
ALTER TABLE `dealer_info_foreign`
  MODIFY `dealer_code` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=387;

--
-- AUTO_INCREMENT for table `dealer_info_old`
--
ALTER TABLE `dealer_info_old`
  MODIFY `dealer_code` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1468;

--
-- AUTO_INCREMENT for table `dealer_pos`
--
ALTER TABLE `dealer_pos`
  MODIFY `dealer_code` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=301;

--
-- AUTO_INCREMENT for table `dealer_type`
--
ALTER TABLE `dealer_type`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `depertment_info`
--
ALTER TABLE `depertment_info`
  MODIFY `dept_id` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `depreciation_rate`
--
ALTER TABLE `depreciation_rate`
  MODIFY `id` int(8) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `designation`
--
ALTER TABLE `designation`
  MODIFY `DESG_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=235;

--
-- AUTO_INCREMENT for table `designation-clouderp`
--
ALTER TABLE `designation-clouderp`
  MODIFY `DESG_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=62;

--
-- AUTO_INCREMENT for table `district_list`
--
ALTER TABLE `district_list`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=66;

--
-- AUTO_INCREMENT for table `division`
--
ALTER TABLE `division`
  MODIFY `division_CODE` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `document_upload`
--
ALTER TABLE `document_upload`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `domai`
--
ALTER TABLE `domai`
  MODIFY `DOMAIN_CODE` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `driver_info`
--
ALTER TABLE `driver_info`
  MODIFY `driver_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `education_detail`
--
ALTER TABLE `education_detail`
  MODIFY `EDUCATION_D_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `employee_info`
--
ALTER TABLE `employee_info`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1005;

--
-- AUTO_INCREMENT for table `error_check_details`
--
ALTER TABLE `error_check_details`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `error_type`
--
ALTER TABLE `error_type`
  MODIFY `error_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `essential_info`
--
ALTER TABLE `essential_info`
  MODIFY `ESSENTIAL_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=935;

--
-- AUTO_INCREMENT for table `essential_info-backup`
--
ALTER TABLE `essential_info-backup`
  MODIFY `ESSENTIAL_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `expense_head`
--
ALTER TABLE `expense_head`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `farmer_info`
--
ALTER TABLE `farmer_info`
  MODIFY `dealer_code` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `fa_register`
--
ALTER TABLE `fa_register`
  MODIFY `id` int(8) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `fg_production`
--
ALTER TABLE `fg_production`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=65;

--
-- AUTO_INCREMENT for table `fg_transfer_details`
--
ALTER TABLE `fg_transfer_details`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `fg_transfer_master`
--
ALTER TABLE `fg_transfer_master`
  MODIFY `st_no` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `field_officer`
--
ALTER TABLE `field_officer`
  MODIFY `emp_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `final_item_list`
--
ALTER TABLE `final_item_list`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=639;

--
-- AUTO_INCREMENT for table `fixed_asset_issue_details`
--
ALTER TABLE `fixed_asset_issue_details`
  MODIFY `id` int(8) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `fixed_asset_issue_master`
--
ALTER TABLE `fixed_asset_issue_master`
  MODIFY `id` int(8) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `fixed_asset_receive_details`
--
ALTER TABLE `fixed_asset_receive_details`
  MODIFY `id` int(8) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `fixed_asset_receive_master`
--
ALTER TABLE `fixed_asset_receive_master`
  MODIFY `id` int(8) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `format_ledger_group`
--
ALTER TABLE `format_ledger_group`
  MODIFY `group_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `fuel_expense`
--
ALTER TABLE `fuel_expense`
  MODIFY `expense_no` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT for table `fuel_expense_detail`
--
ALTER TABLE `fuel_expense_detail`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=51;

--
-- AUTO_INCREMENT for table `grace_type`
--
ALTER TABLE `grace_type`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `grade_settings`
--
ALTER TABLE `grade_settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=424;

--
-- AUTO_INCREMENT for table `group_format`
--
ALTER TABLE `group_format`
  MODIFY `format_id` tinyint(4) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `hearing`
--
ALTER TABLE `hearing`
  MODIFY `hearing_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `hrm_attdump`
--
ALTER TABLE `hrm_attdump`
  MODIFY `sl` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4982;

--
-- AUTO_INCREMENT for table `hrm_attdump_auto`
--
ALTER TABLE `hrm_attdump_auto`
  MODIFY `sl` bigint(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `hrm_attendence_final`
--
ALTER TABLE `hrm_attendence_final`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT for table `hrm_attendence_final_last_backup_mk`
--
ALTER TABLE `hrm_attendence_final_last_backup_mk`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `hrm_att_summary`
--
ALTER TABLE `hrm_att_summary`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1975;

--
-- AUTO_INCREMENT for table `hrm_att_summary_final`
--
ALTER TABLE `hrm_att_summary_final`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `hrm_att_summary_last_backup_mk`
--
ALTER TABLE `hrm_att_summary_last_backup_mk`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `hrm_education_detail`
--
ALTER TABLE `hrm_education_detail`
  MODIFY `EDUCATION_D_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- AUTO_INCREMENT for table `hrm_employee_requisition`
--
ALTER TABLE `hrm_employee_requisition`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `hrm_foc_info`
--
ALTER TABLE `hrm_foc_info`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `hrm_foc_rull_manage`
--
ALTER TABLE `hrm_foc_rull_manage`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `hrm_group`
--
ALTER TABLE `hrm_group`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `hrm_inout`
--
ALTER TABLE `hrm_inout`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=56;

--
-- AUTO_INCREMENT for table `hrm_iom_info`
--
ALTER TABLE `hrm_iom_info`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `hrm_leave_cat_manage`
--
ALTER TABLE `hrm_leave_cat_manage`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `hrm_leave_info`
--
ALTER TABLE `hrm_leave_info`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=173;

--
-- AUTO_INCREMENT for table `hrm_leave_info_old`
--
ALTER TABLE `hrm_leave_info_old`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1974;

--
-- AUTO_INCREMENT for table `hrm_leave_rull_manage`
--
ALTER TABLE `hrm_leave_rull_manage`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `hrm_leave_type`
--
ALTER TABLE `hrm_leave_type`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `hrm_machice_type`
--
ALTER TABLE `hrm_machice_type`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT for table `hrm_moblie_bill`
--
ALTER TABLE `hrm_moblie_bill`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `hrm_od_info`
--
ALTER TABLE `hrm_od_info`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `hrm_od_type`
--
ALTER TABLE `hrm_od_type`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `hrm_offical_tour`
--
ALTER TABLE `hrm_offical_tour`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `hrm_offical_tour_settle`
--
ALTER TABLE `hrm_offical_tour_settle`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `hrm_off_board`
--
ALTER TABLE `hrm_off_board`
  MODIFY `PF_STATUS_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `hrm_payroll_setup`
--
ALTER TABLE `hrm_payroll_setup`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=61;

--
-- AUTO_INCREMENT for table `hrm_pf_type_info`
--
ALTER TABLE `hrm_pf_type_info`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `hrm_portal_setup`
--
ALTER TABLE `hrm_portal_setup`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `hrm_roster_allocation`
--
ALTER TABLE `hrm_roster_allocation`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3756;

--
-- AUTO_INCREMENT for table `hrm_roster_allocation-clouderp`
--
ALTER TABLE `hrm_roster_allocation-clouderp`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=779;

--
-- AUTO_INCREMENT for table `hrm_roster_point`
--
ALTER TABLE `hrm_roster_point`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- AUTO_INCREMENT for table `hrm_schedule_info`
--
ALTER TABLE `hrm_schedule_info`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `hrm_user_access`
--
ALTER TABLE `hrm_user_access`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=401;

--
-- AUTO_INCREMENT for table `hs_code`
--
ALTER TABLE `hs_code`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7382;

--
-- AUTO_INCREMENT for table `ims_details`
--
ALTER TABLE `ims_details`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=123;

--
-- AUTO_INCREMENT for table `ims_master`
--
ALTER TABLE `ims_master`
  MODIFY `ims_no` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=50;

--
-- AUTO_INCREMENT for table `inco_tearms`
--
ALTER TABLE `inco_tearms`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `insurance_company_type`
--
ALTER TABLE `insurance_company_type`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `insurance_payment_voucher`
--
ALTER TABLE `insurance_payment_voucher`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `insurance_refund_voucher`
--
ALTER TABLE `insurance_refund_voucher`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46;

--
-- AUTO_INCREMENT for table `inventory_stock`
--
ALTER TABLE `inventory_stock`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `inventory_stock_transfer`
--
ALTER TABLE `inventory_stock_transfer`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `inventory_type`
--
ALTER TABLE `inventory_type`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `issue_invoice`
--
ALTER TABLE `issue_invoice`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `issue_type`
--
ALTER TABLE `issue_type`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `item_brand`
--
ALTER TABLE `item_brand`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `item_category`
--
ALTER TABLE `item_category`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `item_info_mep`
--
ALTER TABLE `item_info_mep`
  MODIFY `item_id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=100104164;

--
-- AUTO_INCREMENT for table `item_reorder_position`
--
ALTER TABLE `item_reorder_position`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `item_sale_issue`
--
ALTER TABLE `item_sale_issue`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10896;

--
-- AUTO_INCREMENT for table `item_subcategory`
--
ALTER TABLE `item_subcategory`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=197;

--
-- AUTO_INCREMENT for table `job_location_type`
--
ALTER TABLE `job_location_type`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `job_status`
--
ALTER TABLE `job_status`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `journal`
--
ALTER TABLE `journal`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=100815;

--
-- AUTO_INCREMENT for table `journal_010225`
--
ALTER TABLE `journal_010225`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18143;

--
-- AUTO_INCREMENT for table `journal_03102023`
--
ALTER TABLE `journal_03102023`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3734;

--
-- AUTO_INCREMENT for table `journal_050325`
--
ALTER TABLE `journal_050325`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45673;

--
-- AUTO_INCREMENT for table `journal_060725`
--
ALTER TABLE `journal_060725`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=53580;

--
-- AUTO_INCREMENT for table `journal_071222`
--
ALTER TABLE `journal_071222`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1572;

--
-- AUTO_INCREMENT for table `journal_100325`
--
ALTER TABLE `journal_100325`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46056;

--
-- AUTO_INCREMENT for table `journal_101224`
--
ALTER TABLE `journal_101224`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6738;

--
-- AUTO_INCREMENT for table `journal_220325`
--
ALTER TABLE `journal_220325`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46367;

--
-- AUTO_INCREMENT for table `journal_250825`
--
ALTER TABLE `journal_250825`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=72007;

--
-- AUTO_INCREMENT for table `journal_261224`
--
ALTER TABLE `journal_261224`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7018;

--
-- AUTO_INCREMENT for table `journal_270125`
--
ALTER TABLE `journal_270125`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13826;

--
-- AUTO_INCREMENT for table `journal_270825`
--
ALTER TABLE `journal_270825`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=72307;

--
-- AUTO_INCREMENT for table `journal_20230731`
--
ALTER TABLE `journal_20230731`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2771;

--
-- AUTO_INCREMENT for table `journal_20250102`
--
ALTER TABLE `journal_20250102`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7204;

--
-- AUTO_INCREMENT for table `journal_asset_item`
--
ALTER TABLE `journal_asset_item`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `journal_del`
--
ALTER TABLE `journal_del`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=525;

--
-- AUTO_INCREMENT for table `journal_info`
--
ALTER TABLE `journal_info`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `journal_item`
--
ALTER TABLE `journal_item`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=56204;

--
-- AUTO_INCREMENT for table `journal_item_030325`
--
ALTER TABLE `journal_item_030325`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26141;

--
-- AUTO_INCREMENT for table `journal_item_040825`
--
ALTER TABLE `journal_item_040825`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=42713;

--
-- AUTO_INCREMENT for table `journal_item_060725`
--
ALTER TABLE `journal_item_060725`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37957;

--
-- AUTO_INCREMENT for table `journal_item_100325`
--
ALTER TABLE `journal_item_100325`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26336;

--
-- AUTO_INCREMENT for table `journal_item_161025`
--
ALTER TABLE `journal_item_161025`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=49087;

--
-- AUTO_INCREMENT for table `journal_item_190825`
--
ALTER TABLE `journal_item_190825`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43927;

--
-- AUTO_INCREMENT for table `journal_item_200225`
--
ALTER TABLE `journal_item_200225`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25352;

--
-- AUTO_INCREMENT for table `journal_item_210725`
--
ALTER TABLE `journal_item_210725`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40070;

--
-- AUTO_INCREMENT for table `journal_item_220525`
--
ALTER TABLE `journal_item_220525`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32862;

--
-- AUTO_INCREMENT for table `journal_item_250225`
--
ALTER TABLE `journal_item_250225`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25822;

--
-- AUTO_INCREMENT for table `journal_item_261124`
--
ALTER TABLE `journal_item_261124`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12744;

--
-- AUTO_INCREMENT for table `journal_item_261224`
--
ALTER TABLE `journal_item_261224`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12924;

--
-- AUTO_INCREMENT for table `journal_item_270125`
--
ALTER TABLE `journal_item_270125`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16710;

--
-- AUTO_INCREMENT for table `journal_item_270825`
--
ALTER TABLE `journal_item_270825`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=44403;

--
-- AUTO_INCREMENT for table `journal_item_280625`
--
ALTER TABLE `journal_item_280625`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36518;

--
-- AUTO_INCREMENT for table `journal_item_300425`
--
ALTER TABLE `journal_item_300425`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28412;

--
-- AUTO_INCREMENT for table `journal_item_300825`
--
ALTER TABLE `journal_item_300825`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=44817;

--
-- AUTO_INCREMENT for table `journal_item_del`
--
ALTER TABLE `journal_item_del`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=184;

--
-- AUTO_INCREMENT for table `journal_item_delete_log`
--
ALTER TABLE `journal_item_delete_log`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=55881;

--
-- AUTO_INCREMENT for table `journal_item_monir`
--
ALTER TABLE `journal_item_monir`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4469;

--
-- AUTO_INCREMENT for table `journal_item_monir_210725`
--
ALTER TABLE `journal_item_monir_210725`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3460;

--
-- AUTO_INCREMENT for table `journal_item_omar`
--
ALTER TABLE `journal_item_omar`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37917;

--
-- AUTO_INCREMENT for table `journal_old`
--
ALTER TABLE `journal_old`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3137;

--
-- AUTO_INCREMENT for table `lc_bank_entry`
--
ALTER TABLE `lc_bank_entry`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `lc_bank_payment`
--
ALTER TABLE `lc_bank_payment`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `lc_bill_category`
--
ALTER TABLE `lc_bill_category`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `lc_bill_category_back_up`
--
ALTER TABLE `lc_bill_category_back_up`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=68;

--
-- AUTO_INCREMENT for table `lc_bill_payment`
--
ALTER TABLE `lc_bill_payment`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=100;

--
-- AUTO_INCREMENT for table `lc_bill_type`
--
ALTER TABLE `lc_bill_type`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `lc_bill_type_back_up`
--
ALTER TABLE `lc_bill_type_back_up`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `lc_buyer`
--
ALTER TABLE `lc_buyer`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `lc_buyer_category`
--
ALTER TABLE `lc_buyer_category`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `lc_commercial_invoice`
--
ALTER TABLE `lc_commercial_invoice`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `lc_entitlement`
--
ALTER TABLE `lc_entitlement`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `lc_item_unit`
--
ALTER TABLE `lc_item_unit`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `lc_ledger_config`
--
ALTER TABLE `lc_ledger_config`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `lc_loan_type`
--
ALTER TABLE `lc_loan_type`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `lc_ltr_loan`
--
ALTER TABLE `lc_ltr_loan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `lc_master`
--
ALTER TABLE `lc_master`
  MODIFY `lc_no` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `lc_number_setup`
--
ALTER TABLE `lc_number_setup`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `lc_part`
--
ALTER TABLE `lc_part`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `lc_pi_reference_setup`
--
ALTER TABLE `lc_pi_reference_setup`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `lc_product_category`
--
ALTER TABLE `lc_product_category`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `lc_product_item`
--
ALTER TABLE `lc_product_item`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2147483648;

--
-- AUTO_INCREMENT for table `lc_provision_payment`
--
ALTER TABLE `lc_provision_payment`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=91;

--
-- AUTO_INCREMENT for table `lc_purchase_closing`
--
ALTER TABLE `lc_purchase_closing`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `lc_purchase_invoice`
--
ALTER TABLE `lc_purchase_invoice`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `lc_purchase_journal`
--
ALTER TABLE `lc_purchase_journal`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `lc_purchase_master`
--
ALTER TABLE `lc_purchase_master`
  MODIFY `po_no` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `lc_purchase_master_old`
--
ALTER TABLE `lc_purchase_master_old`
  MODIFY `po_no` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- AUTO_INCREMENT for table `lc_purchase_receive`
--
ALTER TABLE `lc_purchase_receive`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `lc_purchase_shipment`
--
ALTER TABLE `lc_purchase_shipment`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=42;

--
-- AUTO_INCREMENT for table `lc_receive`
--
ALTER TABLE `lc_receive`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `lc_type`
--
ALTER TABLE `lc_type`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `lc_workorder`
--
ALTER TABLE `lc_workorder`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `lc_workorder_chalan`
--
ALTER TABLE `lc_workorder_chalan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `lc_workorder_details`
--
ALTER TABLE `lc_workorder_details`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `ledger_group`
--
ALTER TABLE `ledger_group`
  MODIFY `group_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4117002;

--
-- AUTO_INCREMENT for table `ledger_group_100325`
--
ALTER TABLE `ledger_group_100325`
  MODIFY `group_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4114002;

--
-- AUTO_INCREMENT for table `ledger_group_111025`
--
ALTER TABLE `ledger_group_111025`
  MODIFY `group_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4117002;

--
-- AUTO_INCREMENT for table `ledger_group_delete_log`
--
ALTER TABLE `ledger_group_delete_log`
  MODIFY `group_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4114002;

--
-- AUTO_INCREMENT for table `ledger_group_tecno`
--
ALTER TABLE `ledger_group_tecno`
  MODIFY `group_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5701001;

--
-- AUTO_INCREMENT for table `license_all_records`
--
ALTER TABLE `license_all_records`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `license_documents`
--
ALTER TABLE `license_documents`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `license_type`
--
ALTER TABLE `license_type`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `loan_assign`
--
ALTER TABLE `loan_assign`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=197;

--
-- AUTO_INCREMENT for table `loan_assign_101224`
--
ALTER TABLE `loan_assign_101224`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=49;

--
-- AUTO_INCREMENT for table `loan_assign_190125`
--
ALTER TABLE `loan_assign_190125`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=79;

--
-- AUTO_INCREMENT for table `loan_assign_300825`
--
ALTER TABLE `loan_assign_300825`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=193;

--
-- AUTO_INCREMENT for table `loan_assign_311224`
--
ALTER TABLE `loan_assign_311224`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=60;

--
-- AUTO_INCREMENT for table `loan_details`
--
ALTER TABLE `loan_details`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=50028;

--
-- AUTO_INCREMENT for table `loan_journal`
--
ALTER TABLE `loan_journal`
  MODIFY `sr_loan_id` bigint(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `loan_master`
--
ALTER TABLE `loan_master`
  MODIFY `loan_no` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `loan_type`
--
ALTER TABLE `loan_type`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `location`
--
ALTER TABLE `location`
  MODIFY `l_id` int(100) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41338;

--
-- AUTO_INCREMENT for table `mail_forwarding`
--
ALTER TABLE `mail_forwarding`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=438;

--
-- AUTO_INCREMENT for table `maintenance_expense`
--
ALTER TABLE `maintenance_expense`
  MODIFY `expense_no` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `maintenance_expense_detail`
--
ALTER TABLE `maintenance_expense_detail`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `marketing_person`
--
ALTER TABLE `marketing_person`
  MODIFY `person_code` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `marketing_team`
--
ALTER TABLE `marketing_team`
  MODIFY `team_code` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `master_requisition_details`
--
ALTER TABLE `master_requisition_details`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=163;

--
-- AUTO_INCREMENT for table `master_requisition_master`
--
ALTER TABLE `master_requisition_master`
  MODIFY `req_no` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=87;

--
-- AUTO_INCREMENT for table `master_wip_details`
--
ALTER TABLE `master_wip_details`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `master_wip_master`
--
ALTER TABLE `master_wip_master`
  MODIFY `req_no` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `member_info`
--
ALTER TABLE `member_info`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `merchandizer_info`
--
ALTER TABLE `merchandizer_info`
  MODIFY `merchandizer_code` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1426;

--
-- AUTO_INCREMENT for table `mis_assign_person`
--
ALTER TABLE `mis_assign_person`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `mis_location_info`
--
ALTER TABLE `mis_location_info`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `mis_module_info`
--
ALTER TABLE `mis_module_info`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `mis_task`
--
ALTER TABLE `mis_task`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `mis_task_assign`
--
ALTER TABLE `mis_task_assign`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `mis_task_priority`
--
ALTER TABLE `mis_task_priority`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `mis_task_type`
--
ALTER TABLE `mis_task_type`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `mode_of_transport`
--
ALTER TABLE `mode_of_transport`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `module_list`
--
ALTER TABLE `module_list`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `months`
--
ALTER TABLE `months`
  MODIFY `month_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `month_fridays`
--
ALTER TABLE `month_fridays`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `month_type`
--
ALTER TABLE `month_type`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `motorcycle_install`
--
ALTER TABLE `motorcycle_install`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=196;

--
-- AUTO_INCREMENT for table `notice`
--
ALTER TABLE `notice`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `od_type`
--
ALTER TABLE `od_type`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `office_expense`
--
ALTER TABLE `office_expense`
  MODIFY `expense_no` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `office_expense_detail`
--
ALTER TABLE `office_expense_detail`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `office_location`
--
ALTER TABLE `office_location`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=89;

--
-- AUTO_INCREMENT for table `office_timing`
--
ALTER TABLE `office_timing`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `paid_booking`
--
ALTER TABLE `paid_booking`
  MODIFY `booking_id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=396;

--
-- AUTO_INCREMENT for table `paid_booking111`
--
ALTER TABLE `paid_booking111`
  MODIFY `booking_id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=160;

--
-- AUTO_INCREMENT for table `paid_booking_051025`
--
ALTER TABLE `paid_booking_051025`
  MODIFY `booking_id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=383;

--
-- AUTO_INCREMENT for table `paid_booking_130125`
--
ALTER TABLE `paid_booking_130125`
  MODIFY `booking_id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=165;

--
-- AUTO_INCREMENT for table `paid_booking_240425`
--
ALTER TABLE `paid_booking_240425`
  MODIFY `booking_id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=375;

--
-- AUTO_INCREMENT for table `parent_category`
--
ALTER TABLE `parent_category`
  MODIFY `cat_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `payment`
--
ALTER TABLE `payment`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11894;

--
-- AUTO_INCREMENT for table `payment_method`
--
ALTER TABLE `payment_method`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `payment_vendor`
--
ALTER TABLE `payment_vendor`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=74;

--
-- AUTO_INCREMENT for table `payroll_common_deduction`
--
ALTER TABLE `payroll_common_deduction`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `payroll_config`
--
ALTER TABLE `payroll_config`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `payroll_special_head`
--
ALTER TABLE `payroll_special_head`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `PBI_Section`
--
ALTER TABLE `PBI_Section`
  MODIFY `sec_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `performance_appraisal`
--
ALTER TABLE `performance_appraisal`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=139;

--
-- AUTO_INCREMENT for table `personnel_basic_info`
--
ALTER TABLE `personnel_basic_info`
  MODIFY `PBI_ID` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2032;

--
-- AUTO_INCREMENT for table `personnel_basic_info-clouderp`
--
ALTER TABLE `personnel_basic_info-clouderp`
  MODIFY `PBI_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1004;

--
-- AUTO_INCREMENT for table `personnel_basic_info_dem`
--
ALTER TABLE `personnel_basic_info_dem`
  MODIFY `PBI_ID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `pf_status`
--
ALTER TABLE `pf_status`
  MODIFY `PF_STATUS_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `pf_status_old`
--
ALTER TABLE `pf_status_old`
  MODIFY `PF_STATUS_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `pi_details`
--
ALTER TABLE `pi_details`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `pi_master`
--
ALTER TABLE `pi_master`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `pi_terms_condition`
--
ALTER TABLE `pi_terms_condition`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=302;

--
-- AUTO_INCREMENT for table `pi_type`
--
ALTER TABLE `pi_type`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `plant_information`
--
ALTER TABLE `plant_information`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `posting`
--
ALTER TABLE `posting`
  MODIFY `POSTING_CODE` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `pos_gift_offer`
--
ALTER TABLE `pos_gift_offer`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `pos_payment`
--
ALTER TABLE `pos_payment`
  MODIFY `id` int(32) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=55;

--
-- AUTO_INCREMENT for table `pos_payment20230922`
--
ALTER TABLE `pos_payment20230922`
  MODIFY `id` int(32) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=206;

--
-- AUTO_INCREMENT for table `production_factory_overhead`
--
ALTER TABLE `production_factory_overhead`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=672;

--
-- AUTO_INCREMENT for table `production_floor_issue_detail`
--
ALTER TABLE `production_floor_issue_detail`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=152;

--
-- AUTO_INCREMENT for table `production_floor_issue_master`
--
ALTER TABLE `production_floor_issue_master`
  MODIFY `pi_no` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- AUTO_INCREMENT for table `production_floor_receive_detail`
--
ALTER TABLE `production_floor_receive_detail`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `production_floor_receive_detail_receipe_consumption`
--
ALTER TABLE `production_floor_receive_detail_receipe_consumption`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `production_floor_receive_master`
--
ALTER TABLE `production_floor_receive_master`
  MODIFY `pr_no` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `production_floor_return_detail`
--
ALTER TABLE `production_floor_return_detail`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `production_floor_return_master`
--
ALTER TABLE `production_floor_return_master`
  MODIFY `pr_no` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `production_ingredient_detail`
--
ALTER TABLE `production_ingredient_detail`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- AUTO_INCREMENT for table `production_ingredient_formula`
--
ALTER TABLE `production_ingredient_formula`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `production_issue_detail`
--
ALTER TABLE `production_issue_detail`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=176;

--
-- AUTO_INCREMENT for table `production_issue_detail_omar`
--
ALTER TABLE `production_issue_detail_omar`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1078;

--
-- AUTO_INCREMENT for table `production_issue_master`
--
ALTER TABLE `production_issue_master`
  MODIFY `pi_no` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=128;

--
-- AUTO_INCREMENT for table `production_issue_master_omar`
--
ALTER TABLE `production_issue_master_omar`
  MODIFY `pi_no` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=251;

--
-- AUTO_INCREMENT for table `production_line`
--
ALTER TABLE `production_line`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=89;

--
-- AUTO_INCREMENT for table `production_line_fg`
--
ALTER TABLE `production_line_fg`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `production_line_raw`
--
ALTER TABLE `production_line_raw`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=44;

--
-- AUTO_INCREMENT for table `production_plan_order`
--
ALTER TABLE `production_plan_order`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `production_receive_detail`
--
ALTER TABLE `production_receive_detail`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=129;

--
-- AUTO_INCREMENT for table `production_receive_master`
--
ALTER TABLE `production_receive_master`
  MODIFY `pr_no` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=230201000002;

--
-- AUTO_INCREMENT for table `production_rm_consumption`
--
ALTER TABLE `production_rm_consumption`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=219;

--
-- AUTO_INCREMENT for table `production_target`
--
ALTER TABLE `production_target`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `product_asign`
--
ALTER TABLE `product_asign`
  MODIFY `asign_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `product_group`
--
ALTER TABLE `product_group`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `project_list`
--
ALTER TABLE `project_list`
  MODIFY `id` int(30) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=82;

--
-- AUTO_INCREMENT for table `project_staff_detail`
--
ALTER TABLE `project_staff_detail`
  MODIFY `PS_D_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `provident_fund`
--
ALTER TABLE `provident_fund`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `purchase_invoice`
--
ALTER TABLE `purchase_invoice`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3130;

--
-- AUTO_INCREMENT for table `purchase_invoice_200225`
--
ALTER TABLE `purchase_invoice_200225`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1157;

--
-- AUTO_INCREMENT for table `purchase_invoice_270825`
--
ALTER TABLE `purchase_invoice_270825`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2984;

--
-- AUTO_INCREMENT for table `purchase_item_return_details`
--
ALTER TABLE `purchase_item_return_details`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `purchase_item_return_master`
--
ALTER TABLE `purchase_item_return_master`
  MODIFY `oi_no` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `purchase_master`
--
ALTER TABLE `purchase_master`
  MODIFY `po_no` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=427;

--
-- AUTO_INCREMENT for table `purchase_master_270825`
--
ALTER TABLE `purchase_master_270825`
  MODIFY `po_no` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=346;

--
-- AUTO_INCREMENT for table `purchase_receive`
--
ALTER TABLE `purchase_receive`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1424;

--
-- AUTO_INCREMENT for table `purchase_receive_200225`
--
ALTER TABLE `purchase_receive_200225`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=786;

--
-- AUTO_INCREMENT for table `purchase_receive_270825`
--
ALTER TABLE `purchase_receive_270825`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1276;

--
-- AUTO_INCREMENT for table `purchase_receive_asset`
--
ALTER TABLE `purchase_receive_asset`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=88;

--
-- AUTO_INCREMENT for table `purchase_return_details`
--
ALTER TABLE `purchase_return_details`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `purchase_return_details_100325`
--
ALTER TABLE `purchase_return_details_100325`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=73;

--
-- AUTO_INCREMENT for table `purchase_return_master`
--
ALTER TABLE `purchase_return_master`
  MODIFY `pr_no` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `purchase_return_master_100325`
--
ALTER TABLE `purchase_return_master_100325`
  MODIFY `pr_no` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=55;

--
-- AUTO_INCREMENT for table `purchase_return_type`
--
ALTER TABLE `purchase_return_type`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `quotation_detail`
--
ALTER TABLE `quotation_detail`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=535;

--
-- AUTO_INCREMENT for table `quotation_master`
--
ALTER TABLE `quotation_master`
  MODIFY `quotation_no` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=284;

--
-- AUTO_INCREMENT for table `receipt`
--
ALTER TABLE `receipt`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29343;

--
-- AUTO_INCREMENT for table `receipt_from_customer`
--
ALTER TABLE `receipt_from_customer`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `recipe_issue_detail`
--
ALTER TABLE `recipe_issue_detail`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `recipe_issue_master`
--
ALTER TABLE `recipe_issue_master`
  MODIFY `pi_no` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- AUTO_INCREMENT for table `reference_person`
--
ALTER TABLE `reference_person`
  MODIFY `RPERSON_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `regUser`
--
ALTER TABLE `regUser`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `requisition_fg_master`
--
ALTER TABLE `requisition_fg_master`
  MODIFY `req_no` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=662;

--
-- AUTO_INCREMENT for table `requisition_fg_order`
--
ALTER TABLE `requisition_fg_order`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3499;

--
-- AUTO_INCREMENT for table `requisition_master`
--
ALTER TABLE `requisition_master`
  MODIFY `req_no` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=164;

--
-- AUTO_INCREMENT for table `requisition_master_cfr`
--
ALTER TABLE `requisition_master_cfr`
  MODIFY `req_no` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=166;

--
-- AUTO_INCREMENT for table `requisition_master_stationary`
--
ALTER TABLE `requisition_master_stationary`
  MODIFY `req_no` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=734;

--
-- AUTO_INCREMENT for table `requisition_order`
--
ALTER TABLE `requisition_order`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1412;

--
-- AUTO_INCREMENT for table `requisition_order_cfr`
--
ALTER TABLE `requisition_order_cfr`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1315;

--
-- AUTO_INCREMENT for table `requisition_order_stationary`
--
ALTER TABLE `requisition_order_stationary`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3644;

--
-- AUTO_INCREMENT for table `requisition_order_stationary_310725`
--
ALTER TABLE `requisition_order_stationary_310725`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2945;

--
-- AUTO_INCREMENT for table `return_invoice`
--
ALTER TABLE `return_invoice`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `rm_consumption`
--
ALTER TABLE `rm_consumption`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `salary_advance`
--
ALTER TABLE `salary_advance`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `salary_attendence`
--
ALTER TABLE `salary_attendence`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `salary_attendence_old`
--
ALTER TABLE `salary_attendence_old`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `salary_bonus`
--
ALTER TABLE `salary_bonus`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `salary_demo`
--
ALTER TABLE `salary_demo`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `salary_holy_day`
--
ALTER TABLE `salary_holy_day`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=64;

--
-- AUTO_INCREMENT for table `salary_info`
--
ALTER TABLE `salary_info`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=75;

--
-- AUTO_INCREMENT for table `salary_info_kawsar`
--
ALTER TABLE `salary_info_kawsar`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `salary_months`
--
ALTER TABLE `salary_months`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `sales_base_area`
--
ALTER TABLE `sales_base_area`
  MODIFY `BASE_AREA_CODE` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=211;

--
-- AUTO_INCREMENT for table `sales_commission_agent`
--
ALTER TABLE `sales_commission_agent`
  MODIFY `ca_id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=239;

--
-- AUTO_INCREMENT for table `sales_depot_price`
--
ALTER TABLE `sales_depot_price`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT for table `Sales_force_management`
--
ALTER TABLE `Sales_force_management`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `sales_invoice`
--
ALTER TABLE `sales_invoice`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `sales_price_dealer`
--
ALTER TABLE `sales_price_dealer`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=62;

--
-- AUTO_INCREMENT for table `sales_price_dealer_type`
--
ALTER TABLE `sales_price_dealer_type`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;

--
-- AUTO_INCREMENT for table `sales_price_warehouse`
--
ALTER TABLE `sales_price_warehouse`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1406;

--
-- AUTO_INCREMENT for table `sales_price_warehouse_updump`
--
ALTER TABLE `sales_price_warehouse_updump`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1373;

--
-- AUTO_INCREMENT for table `sales_return_type`
--
ALTER TABLE `sales_return_type`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `sales_target`
--
ALTER TABLE `sales_target`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `sales_type`
--
ALTER TABLE `sales_type`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `sale_chalan_bill`
--
ALTER TABLE `sale_chalan_bill`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `sale_do_chalan`
--
ALTER TABLE `sale_do_chalan`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26973;

--
-- AUTO_INCREMENT for table `sale_do_chalan_05`
--
ALTER TABLE `sale_do_chalan_05`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19243;

--
-- AUTO_INCREMENT for table `sale_do_chalan_051025`
--
ALTER TABLE `sale_do_chalan_051025`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19243;

--
-- AUTO_INCREMENT for table `sale_do_chalan_051025main`
--
ALTER TABLE `sale_do_chalan_051025main`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19243;

--
-- AUTO_INCREMENT for table `sale_do_chalan_220525`
--
ALTER TABLE `sale_do_chalan_220525`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13224;

--
-- AUTO_INCREMENT for table `sale_do_chalan_261124`
--
ALTER TABLE `sale_do_chalan_261124`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=94;

--
-- AUTO_INCREMENT for table `sale_do_chalan_270125`
--
ALTER TABLE `sale_do_chalan_270125`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3601;

--
-- AUTO_INCREMENT for table `sale_do_chalan_281224`
--
ALTER TABLE `sale_do_chalan_281224`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=190;

--
-- AUTO_INCREMENT for table `sale_do_chalan_delete_log`
--
ALTER TABLE `sale_do_chalan_delete_log`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12659;

--
-- AUTO_INCREMENT for table `sale_do_details`
--
ALTER TABLE `sale_do_details`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27491;

--
-- AUTO_INCREMENT for table `sale_do_details_220525`
--
ALTER TABLE `sale_do_details_220525`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12965;

--
-- AUTO_INCREMENT for table `sale_do_details_241124`
--
ALTER TABLE `sale_do_details_241124`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=120;

--
-- AUTO_INCREMENT for table `sale_do_details_270125`
--
ALTER TABLE `sale_do_details_270125`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9641;

--
-- AUTO_INCREMENT for table `sale_do_details_delete_log`
--
ALTER TABLE `sale_do_details_delete_log`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24113;

--
-- AUTO_INCREMENT for table `sale_do_details_foreign`
--
ALTER TABLE `sale_do_details_foreign`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3214;

--
-- AUTO_INCREMENT for table `sale_do_master`
--
ALTER TABLE `sale_do_master`
  MODIFY `do_no` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14380;

--
-- AUTO_INCREMENT for table `sale_do_master_05`
--
ALTER TABLE `sale_do_master_05`
  MODIFY `do_no` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10383;

--
-- AUTO_INCREMENT for table `sale_do_master_051025`
--
ALTER TABLE `sale_do_master_051025`
  MODIFY `do_no` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10383;

--
-- AUTO_INCREMENT for table `sale_do_master_220525`
--
ALTER TABLE `sale_do_master_220525`
  MODIFY `do_no` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7461;

--
-- AUTO_INCREMENT for table `sale_do_master_241124`
--
ALTER TABLE `sale_do_master_241124`
  MODIFY `do_no` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `sale_do_master_foreign`
--
ALTER TABLE `sale_do_master_foreign`
  MODIFY `do_no` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=442;

--
-- AUTO_INCREMENT for table `sale_exp_category`
--
ALTER TABLE `sale_exp_category`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=44;

--
-- AUTO_INCREMENT for table `sale_exp_details`
--
ALTER TABLE `sale_exp_details`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=68;

--
-- AUTO_INCREMENT for table `sale_exp_master`
--
ALTER TABLE `sale_exp_master`
  MODIFY `exp_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `sale_exp_type`
--
ALTER TABLE `sale_exp_type`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `sale_gift_offer`
--
ALTER TABLE `sale_gift_offer`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- AUTO_INCREMENT for table `sale_other_details`
--
ALTER TABLE `sale_other_details`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=351;

--
-- AUTO_INCREMENT for table `sale_other_master`
--
ALTER TABLE `sale_other_master`
  MODIFY `do_no` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=120;

--
-- AUTO_INCREMENT for table `sale_pos_details`
--
ALTER TABLE `sale_pos_details`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=121;

--
-- AUTO_INCREMENT for table `sale_pos_details20230922`
--
ALTER TABLE `sale_pos_details20230922`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=475;

--
-- AUTO_INCREMENT for table `sale_pos_master`
--
ALTER TABLE `sale_pos_master`
  MODIFY `pos_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=66;

--
-- AUTO_INCREMENT for table `sale_pos_master20230922`
--
ALTER TABLE `sale_pos_master20230922`
  MODIFY `pos_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=237;

--
-- AUTO_INCREMENT for table `sale_requisition_details`
--
ALTER TABLE `sale_requisition_details`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=86;

--
-- AUTO_INCREMENT for table `sale_requisition_master`
--
ALTER TABLE `sale_requisition_master`
  MODIFY `do_no` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=127;

--
-- AUTO_INCREMENT for table `sale_return_details`
--
ALTER TABLE `sale_return_details`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=144;

--
-- AUTO_INCREMENT for table `sale_return_master`
--
ALTER TABLE `sale_return_master`
  MODIFY `sr_no` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2023033001094;

--
-- AUTO_INCREMENT for table `sale_target_setup`
--
ALTER TABLE `sale_target_setup`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=192;

--
-- AUTO_INCREMENT for table `schedule_setup_new`
--
ALTER TABLE `schedule_setup_new`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9666;

--
-- AUTO_INCREMENT for table `secondary_journal`
--
ALTER TABLE `secondary_journal`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=100819;

--
-- AUTO_INCREMENT for table `secondary_journal_010225`
--
ALTER TABLE `secondary_journal_010225`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18143;

--
-- AUTO_INCREMENT for table `secondary_journal_050325`
--
ALTER TABLE `secondary_journal_050325`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45898;

--
-- AUTO_INCREMENT for table `secondary_journal_06_01_25`
--
ALTER TABLE `secondary_journal_06_01_25`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7657;

--
-- AUTO_INCREMENT for table `secondary_journal_060725`
--
ALTER TABLE `secondary_journal_060725`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=53696;

--
-- AUTO_INCREMENT for table `secondary_journal_070125`
--
ALTER TABLE `secondary_journal_070125`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7690;

--
-- AUTO_INCREMENT for table `secondary_journal_18_01_25`
--
ALTER TABLE `secondary_journal_18_01_25`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9904;

--
-- AUTO_INCREMENT for table `secondary_journal_100325`
--
ALTER TABLE `secondary_journal_100325`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46056;

--
-- AUTO_INCREMENT for table `secondary_journal_101224`
--
ALTER TABLE `secondary_journal_101224`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6738;

--
-- AUTO_INCREMENT for table `secondary_journal_220325`
--
ALTER TABLE `secondary_journal_220325`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46369;

--
-- AUTO_INCREMENT for table `secondary_journal_250825`
--
ALTER TABLE `secondary_journal_250825`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=72007;

--
-- AUTO_INCREMENT for table `secondary_journal_261124`
--
ALTER TABLE `secondary_journal_261124`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6358;

--
-- AUTO_INCREMENT for table `secondary_journal_261224`
--
ALTER TABLE `secondary_journal_261224`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7041;

--
-- AUTO_INCREMENT for table `secondary_journal_270125`
--
ALTER TABLE `secondary_journal_270125`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14258;

--
-- AUTO_INCREMENT for table `secondary_journal_270825`
--
ALTER TABLE `secondary_journal_270825`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=72403;

--
-- AUTO_INCREMENT for table `secondary_journal_20250102`
--
ALTER TABLE `secondary_journal_20250102`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7543;

--
-- AUTO_INCREMENT for table `secondary_journal_old`
--
ALTER TABLE `secondary_journal_old`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3137;

--
-- AUTO_INCREMENT for table `service_customer`
--
ALTER TABLE `service_customer`
  MODIFY `customer_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=61;

--
-- AUTO_INCREMENT for table `sr_loan`
--
ALTER TABLE `sr_loan`
  MODIFY `sr_loan_id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1263;

--
-- AUTO_INCREMENT for table `sr_loan04_06_24`
--
ALTER TABLE `sr_loan04_06_24`
  MODIFY `sr_loan_id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=59;

--
-- AUTO_INCREMENT for table `sr_loan_061025`
--
ALTER TABLE `sr_loan_061025`
  MODIFY `sr_loan_id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=86;

--
-- AUTO_INCREMENT for table `sr_loan_101025`
--
ALTER TABLE `sr_loan_101025`
  MODIFY `sr_loan_id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=86;

--
-- AUTO_INCREMENT for table `sr_loan_return`
--
ALTER TABLE `sr_loan_return`
  MODIFY `sr_loan_id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=301;

--
-- AUTO_INCREMENT for table `sr_loan_return_070325`
--
ALTER TABLE `sr_loan_return_070325`
  MODIFY `sr_loan_id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=67;

--
-- AUTO_INCREMENT for table `sr_loan_return_101025`
--
ALTER TABLE `sr_loan_return_101025`
  MODIFY `sr_loan_id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=260;

--
-- AUTO_INCREMENT for table `sr_token`
--
ALTER TABLE `sr_token`
  MODIFY `sr_id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21554;

--
-- AUTO_INCREMENT for table `sr_token_051025`
--
ALTER TABLE `sr_token_051025`
  MODIFY `sr_id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21551;

--
-- AUTO_INCREMENT for table `sr_token_091224`
--
ALTER TABLE `sr_token_091224`
  MODIFY `sr_id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9874;

--
-- AUTO_INCREMENT for table `sr_token_130125`
--
ALTER TABLE `sr_token_130125`
  MODIFY `sr_id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9875;

--
-- AUTO_INCREMENT for table `sr_token_160225`
--
ALTER TABLE `sr_token_160225`
  MODIFY `sr_id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9880;

--
-- AUTO_INCREMENT for table `sr_token_160425`
--
ALTER TABLE `sr_token_160425`
  MODIFY `sr_id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9881;

--
-- AUTO_INCREMENT for table `sr_token_170525`
--
ALTER TABLE `sr_token_170525`
  MODIFY `sr_id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17377;

--
-- AUTO_INCREMENT for table `sr_token_190525`
--
ALTER TABLE `sr_token_190525`
  MODIFY `sr_id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18870;

--
-- AUTO_INCREMENT for table `sr_token_300425`
--
ALTER TABLE `sr_token_300425`
  MODIFY `sr_id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11203;

--
-- AUTO_INCREMENT for table `sr_token_delete_log`
--
ALTER TABLE `sr_token_delete_log`
  MODIFY `sr_id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21546;

--
-- AUTO_INCREMENT for table `ss_do_chalan`
--
ALTER TABLE `ss_do_chalan`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2389;

--
-- AUTO_INCREMENT for table `ss_do_details`
--
ALTER TABLE `ss_do_details`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2911;

--
-- AUTO_INCREMENT for table `ss_do_master`
--
ALTER TABLE `ss_do_master`
  MODIFY `do_no` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1763;

--
-- AUTO_INCREMENT for table `ss_do_master_old`
--
ALTER TABLE `ss_do_master_old`
  MODIFY `do_no` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1552;

--
-- AUTO_INCREMENT for table `ss_gift_offer`
--
ALTER TABLE `ss_gift_offer`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `ss_issue_details`
--
ALTER TABLE `ss_issue_details`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `ss_issue_master`
--
ALTER TABLE `ss_issue_master`
  MODIFY `oi_no` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `ss_journal_item`
--
ALTER TABLE `ss_journal_item`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3207;

--
-- AUTO_INCREMENT for table `ss_location_log`
--
ALTER TABLE `ss_location_log`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=468;

--
-- AUTO_INCREMENT for table `ss_receive_details`
--
ALTER TABLE `ss_receive_details`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `ss_receive_master`
--
ALTER TABLE `ss_receive_master`
  MODIFY `or_no` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `ss_route`
--
ALTER TABLE `ss_route`
  MODIFY `route_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1751;

--
-- AUTO_INCREMENT for table `ss_schedule`
--
ALTER TABLE `ss_schedule`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=435;

--
-- AUTO_INCREMENT for table `ss_shop`
--
ALTER TABLE `ss_shop`
  MODIFY `dealer_code` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `ss_target_ratio`
--
ALTER TABLE `ss_target_ratio`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=52;

--
-- AUTO_INCREMENT for table `ss_target_upload`
--
ALTER TABLE `ss_target_upload`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `ss_user`
--
ALTER TABLE `ss_user`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=333;

--
-- AUTO_INCREMENT for table `ss_user_dsr`
--
ALTER TABLE `ss_user_dsr`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `ss_user_log`
--
ALTER TABLE `ss_user_log`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `ss_user_old`
--
ALTER TABLE `ss_user_old`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=333;

--
-- AUTO_INCREMENT for table `stock_price_type`
--
ALTER TABLE `stock_price_type`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `stu_course_register`
--
ALTER TABLE `stu_course_register`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `sub_class`
--
ALTER TABLE `sub_class`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `sub_ledger`
--
ALTER TABLE `sub_ledger`
  MODIFY `sub_ledger_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4066000300380001;

--
-- AUTO_INCREMENT for table `sub_ledger_100325`
--
ALTER TABLE `sub_ledger_100325`
  MODIFY `sub_ledger_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4066000300380001;

--
-- AUTO_INCREMENT for table `sub_region`
--
ALTER TABLE `sub_region`
  MODIFY `SUB_REGION_CODE` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `sub_sub_ledger`
--
ALTER TABLE `sub_sub_ledger`
  MODIFY `sub_sub_ledger_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1051000700010014;

--
-- AUTO_INCREMENT for table `sub_sub_ledger_100325`
--
ALTER TABLE `sub_sub_ledger_100325`
  MODIFY `sub_sub_ledger_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1051000700010014;

--
-- AUTO_INCREMENT for table `system_acc_config`
--
ALTER TABLE `system_acc_config`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `system_acc_lock_details`
--
ALTER TABLE `system_acc_lock_details`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=380;

--
-- AUTO_INCREMENT for table `system_acc_lock_master`
--
ALTER TABLE `system_acc_lock_master`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=58;

--
-- AUTO_INCREMENT for table `system_cr_dr_check_details`
--
ALTER TABLE `system_cr_dr_check_details`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `system_cr_dr_check_master`
--
ALTER TABLE `system_cr_dr_check_master`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `system_finance_config`
--
ALTER TABLE `system_finance_config`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `system_finance_lock_details`
--
ALTER TABLE `system_finance_lock_details`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=105;

--
-- AUTO_INCREMENT for table `system_finance_lock_master`
--
ALTER TABLE `system_finance_lock_master`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `system_stock_config`
--
ALTER TABLE `system_stock_config`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `system_stock_lock_details`
--
ALTER TABLE `system_stock_lock_details`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=323;

--
-- AUTO_INCREMENT for table `system_stock_lock_master`
--
ALTER TABLE `system_stock_lock_master`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- AUTO_INCREMENT for table `tada`
--
ALTER TABLE `tada`
  MODIFY `id` int(8) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `task_assign_master`
--
ALTER TABLE `task_assign_master`
  MODIFY `task_no` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `task_issue`
--
ALTER TABLE `task_issue`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `task_list`
--
ALTER TABLE `task_list`
  MODIFY `id` int(30) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=83;

--
-- AUTO_INCREMENT for table `task_manage`
--
ALTER TABLE `task_manage`
  MODIFY `id` int(8) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `teams`
--
ALTER TABLE `teams`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=57;

--
-- AUTO_INCREMENT for table `tenor_days`
--
ALTER TABLE `tenor_days`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `terms_condition_setup`
--
ALTER TABLE `terms_condition_setup`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `tools`
--
ALTER TABLE `tools`
  MODIFY `driver_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tool_maintenance`
--
ALTER TABLE `tool_maintenance`
  MODIFY `expense_no` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `tool_maintenance_detail`
--
ALTER TABLE `tool_maintenance_detail`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `transport_company_type`
--
ALTER TABLE `transport_company_type`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `unit_management`
--
ALTER TABLE `unit_management`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `unit_officer`
--
ALTER TABLE `unit_officer`
  MODIFY `emp_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users_basic_permission`
--
ALTER TABLE `users_basic_permission`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;

--
-- AUTO_INCREMENT for table `user_action_log`
--
ALTER TABLE `user_action_log`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=637658;

--
-- AUTO_INCREMENT for table `user_activity_control`
--
ALTER TABLE `user_activity_control`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=131;

--
-- AUTO_INCREMENT for table `user_activity_log`
--
ALTER TABLE `user_activity_log`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `user_activity_management`
--
ALTER TABLE `user_activity_management`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10085;

--
-- AUTO_INCREMENT for table `user_activity_management_110925`
--
ALTER TABLE `user_activity_management_110925`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10082;

--
-- AUTO_INCREMENT for table `user_activity_management_290625`
--
ALTER TABLE `user_activity_management_290625`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10078;

--
-- AUTO_INCREMENT for table `user_cookie_log`
--
ALTER TABLE `user_cookie_log`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1143;

--
-- AUTO_INCREMENT for table `user_feature_manage`
--
ALTER TABLE `user_feature_manage`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1115;

--
-- AUTO_INCREMENT for table `user_feature_manage_backup`
--
ALTER TABLE `user_feature_manage_backup`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=992;

--
-- AUTO_INCREMENT for table `user_group`
--
ALTER TABLE `user_group`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=86;

--
-- AUTO_INCREMENT for table `user_management`
--
ALTER TABLE `user_management`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `user_module_define`
--
ALTER TABLE `user_module_define`
  MODIFY `ge_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=833;

--
-- AUTO_INCREMENT for table `user_module_manage`
--
ALTER TABLE `user_module_manage`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `user_module_order_list`
--
ALTER TABLE `user_module_order_list`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=108;

--
-- AUTO_INCREMENT for table `user_page_managbackup`
--
ALTER TABLE `user_page_managbackup`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1081;

--
-- AUTO_INCREMENT for table `user_page_manage`
--
ALTER TABLE `user_page_manage`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1504;

--
-- AUTO_INCREMENT for table `user_productivity`
--
ALTER TABLE `user_productivity`
  MODIFY `id` int(30) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=82;

--
-- AUTO_INCREMENT for table `user_roll_activity`
--
ALTER TABLE `user_roll_activity`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31627;

--
-- AUTO_INCREMENT for table `user_type`
--
ALTER TABLE `user_type`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `vehicle_documents`
--
ALTER TABLE `vehicle_documents`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `vehicle_doc_type`
--
ALTER TABLE `vehicle_doc_type`
  MODIFY `id` int(8) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `vehicle_info`
--
ALTER TABLE `vehicle_info`
  MODIFY `vehicle_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `vehicle_log_book`
--
ALTER TABLE `vehicle_log_book`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `vehicle_recurring_period`
--
ALTER TABLE `vehicle_recurring_period`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `vehicle_requisition`
--
ALTER TABLE `vehicle_requisition`
  MODIFY `req_no` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `vehicle_type`
--
ALTER TABLE `vehicle_type`
  MODIFY `id` int(8) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `vehicle_vendor`
--
ALTER TABLE `vehicle_vendor`
  MODIFY `vendor_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `vendor`
--
ALTER TABLE `vendor`
  MODIFY `vendor_id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=66;

--
-- AUTO_INCREMENT for table `vendor_category`
--
ALTER TABLE `vendor_category`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- AUTO_INCREMENT for table `vendor_foreign`
--
ALTER TABLE `vendor_foreign`
  MODIFY `vendor_id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `vendor_message`
--
ALTER TABLE `vendor_message`
  MODIFY `id` int(8) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `vendor_notice`
--
ALTER TABLE `vendor_notice`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `vendor_type`
--
ALTER TABLE `vendor_type`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `voucher_approval_matrix`
--
ALTER TABLE `voucher_approval_matrix`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `voucher_config`
--
ALTER TABLE `voucher_config`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `voucher_config_backup_omar_13_08_21`
--
ALTER TABLE `voucher_config_backup_omar_13_08_21`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `warehouse`
--
ALTER TABLE `warehouse`
  MODIFY `warehouse_id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3752;

--
-- AUTO_INCREMENT for table `warehouse_081025`
--
ALTER TABLE `warehouse_081025`
  MODIFY `warehouse_id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3752;

--
-- AUTO_INCREMENT for table `warehouse_black_tea_other_receive`
--
ALTER TABLE `warehouse_black_tea_other_receive`
  MODIFY `or_no` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `warehouse_black_tea_other_receive_detail`
--
ALTER TABLE `warehouse_black_tea_other_receive_detail`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `warehouse_damage_receive`
--
ALTER TABLE `warehouse_damage_receive`
  MODIFY `or_no` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=141;

--
-- AUTO_INCREMENT for table `warehouse_damage_receive_detail`
--
ALTER TABLE `warehouse_damage_receive_detail`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=589;

--
-- AUTO_INCREMENT for table `warehouse_define`
--
ALTER TABLE `warehouse_define`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=60;

--
-- AUTO_INCREMENT for table `warehouse_other_issue`
--
ALTER TABLE `warehouse_other_issue`
  MODIFY `oi_no` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=794;

--
-- AUTO_INCREMENT for table `warehouse_other_issue_310725`
--
ALTER TABLE `warehouse_other_issue_310725`
  MODIFY `oi_no` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=636;

--
-- AUTO_INCREMENT for table `warehouse_other_issue_detail`
--
ALTER TABLE `warehouse_other_issue_detail`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4446;

--
-- AUTO_INCREMENT for table `warehouse_other_issue_detail_060725`
--
ALTER TABLE `warehouse_other_issue_detail_060725`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3363;

--
-- AUTO_INCREMENT for table `warehouse_other_issue_detail_210725`
--
ALTER TABLE `warehouse_other_issue_detail_210725`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3396;

--
-- AUTO_INCREMENT for table `warehouse_other_issue_detail_300825`
--
ALTER TABLE `warehouse_other_issue_detail_300825`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3847;

--
-- AUTO_INCREMENT for table `warehouse_other_issue_detail_310725`
--
ALTER TABLE `warehouse_other_issue_detail_310725`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3581;

--
-- AUTO_INCREMENT for table `warehouse_other_receive`
--
ALTER TABLE `warehouse_other_receive`
  MODIFY `or_no` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21565;

--
-- AUTO_INCREMENT for table `warehouse_other_received_master`
--
ALTER TABLE `warehouse_other_received_master`
  MODIFY `oi_no` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `warehouse_other_received_master_details`
--
ALTER TABLE `warehouse_other_received_master_details`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=192;

--
-- AUTO_INCREMENT for table `warehouse_other_receive_0501`
--
ALTER TABLE `warehouse_other_receive_0501`
  MODIFY `or_no` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21562;

--
-- AUTO_INCREMENT for table `warehouse_other_receive_051025`
--
ALTER TABLE `warehouse_other_receive_051025`
  MODIFY `or_no` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21562;

--
-- AUTO_INCREMENT for table `warehouse_other_receive_051025_main`
--
ALTER TABLE `warehouse_other_receive_051025_main`
  MODIFY `or_no` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21562;

--
-- AUTO_INCREMENT for table `warehouse_other_receive_130125`
--
ALTER TABLE `warehouse_other_receive_130125`
  MODIFY `or_no` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9838;

--
-- AUTO_INCREMENT for table `warehouse_other_receive_160225`
--
ALTER TABLE `warehouse_other_receive_160225`
  MODIFY `or_no` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9839;

--
-- AUTO_INCREMENT for table `warehouse_other_receive_190525`
--
ALTER TABLE `warehouse_other_receive_190525`
  MODIFY `or_no` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19070;

--
-- AUTO_INCREMENT for table `warehouse_other_receive_300425`
--
ALTER TABLE `warehouse_other_receive_300425`
  MODIFY `or_no` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11258;

--
-- AUTO_INCREMENT for table `warehouse_other_receive_delete_log`
--
ALTER TABLE `warehouse_other_receive_delete_log`
  MODIFY `or_no` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21558;

--
-- AUTO_INCREMENT for table `warehouse_other_receive_detail`
--
ALTER TABLE `warehouse_other_receive_detail`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21564;

--
-- AUTO_INCREMENT for table `warehouse_other_receive_detail_130125`
--
ALTER TABLE `warehouse_other_receive_detail_130125`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9838;

--
-- AUTO_INCREMENT for table `warehouse_other_receive_detail_160225`
--
ALTER TABLE `warehouse_other_receive_detail_160225`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9839;

--
-- AUTO_INCREMENT for table `warehouse_other_receive_detail_300425`
--
ALTER TABLE `warehouse_other_receive_detail_300425`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11258;

--
-- AUTO_INCREMENT for table `warehouse_other_receive_detail_delete_log`
--
ALTER TABLE `warehouse_other_receive_detail_delete_log`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21558;

--
-- AUTO_INCREMENT for table `warehouse_section`
--
ALTER TABLE `warehouse_section`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `warehouse_transfer_detail`
--
ALTER TABLE `warehouse_transfer_detail`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=264;

--
-- AUTO_INCREMENT for table `warehouse_transfer_master`
--
ALTER TABLE `warehouse_transfer_master`
  MODIFY `pi_no` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `zon`
--
ALTER TABLE `zon`
  MODIFY `ZONE_CODE` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46;

--
-- AUTO_INCREMENT for table `zonal_incharge`
--
ALTER TABLE `zonal_incharge`
  MODIFY `emp_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `zonal_manager`
--
ALTER TABLE `zonal_manager`
  MODIFY `emp_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `zon_171225`
--
ALTER TABLE `zon_171225`
  MODIFY `ZONE_CODE` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46;
--COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
