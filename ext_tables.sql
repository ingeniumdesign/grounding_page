--
-- Table structure for extending pages
--
CREATE TABLE pages (
    tx_grounding_entity_class varchar(255) DEFAULT '' NOT NULL,
    tx_grounding_schema_type varchar(255) DEFAULT '' NOT NULL,
    tx_grounding_status varchar(20) DEFAULT 'active' NOT NULL,
    tx_grounding_reviewed_by varchar(255) DEFAULT '' NOT NULL,
    tx_grounding_reviewed_by_type varchar(20) DEFAULT 'Person' NOT NULL,
    tx_grounding_last_reviewed date DEFAULT NULL,
);

--
-- Table structure for extending tt_content
--
CREATE TABLE tt_content (
    tx_grounding_entries int(11) unsigned DEFAULT '0' NOT NULL,
    tx_grounding_section_type varchar(20) DEFAULT 'facts' NOT NULL,
    tx_grounding_human_notice_text text,
    tx_grounding_disambiguation_text text,
    tx_grounding_trust_signals_text text,
);

--
-- Table structure for entry records (IRRE)
--
CREATE TABLE tx_groundingpage_domain_model_entry (
    uid int(11) NOT NULL auto_increment,
    pid int(11) DEFAULT '0' NOT NULL,
    tstamp int(11) unsigned DEFAULT '0' NOT NULL,
    crdate int(11) unsigned DEFAULT '0' NOT NULL,
    deleted smallint(5) unsigned DEFAULT '0' NOT NULL,
    hidden smallint(5) unsigned DEFAULT '0' NOT NULL,
    sorting int(11) DEFAULT '0' NOT NULL,

    content_element int(11) unsigned DEFAULT '0' NOT NULL,
    entry_key varchar(255) DEFAULT '' NOT NULL,
    entry_value text,

    sys_language_uid int(11) DEFAULT '0' NOT NULL,
    l10n_parent int(11) unsigned DEFAULT '0' NOT NULL,
    l10n_diffsource mediumblob,

    PRIMARY KEY (uid),
    KEY parent (pid),
    KEY content_element (content_element),
    KEY language (sys_language_uid, l10n_parent),
);
