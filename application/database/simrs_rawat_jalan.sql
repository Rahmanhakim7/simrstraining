--
-- PostgreSQL database dump
--

\restrict 8fQSpSf0gzk0j9We7RQijV7e0aBi0hyjbbrMNS2mNyqaMisWWtzE5pbPUhY5r14

-- Dumped from database version 18.6
-- Dumped by pg_dump version 18.6

-- Started on 2026-12-09 08:47:41

SET statement_timeout = 0;
SET lock_timeout = 0;
SET idle_in_transaction_session_timeout = 0;
SET transaction_timeout = 0;
SET client_encoding = 'UTF8';
SET standard_conforming_strings = on;
SELECT pg_catalog.set_config('search_path', '', false);
SET check_function_bodies = false;
SET xmloption = content;
SET client_min_messages = warning;
SET row_security = off;

SET default_tablespace = '';

SET default_table_access_method = heap;

--
-- TOC entry 224 (class 1259 OID 82662)
-- Name: doctors; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.doctors (
    id bigint NOT NULL,
    polyclinic_id bigint NOT NULL,
    name character varying(150) NOT NULL,
    sip_number character varying(50) NOT NULL,
    gender character varying(10) NOT NULL,
    phone character varying(20),
    address text,
    is_active boolean DEFAULT true NOT NULL,
    created_at timestamp without time zone DEFAULT CURRENT_TIMESTAMP,
    updated_at timestamp without time zone DEFAULT CURRENT_TIMESTAMP,
    user_id bigint,
    CONSTRAINT doctors_gender_check CHECK (((gender)::text = ANY ((ARRAY['L'::character varying, 'P'::character varying])::text[])))
);


ALTER TABLE public.doctors OWNER TO postgres;

--
-- TOC entry 223 (class 1259 OID 82661)
-- Name: doctors_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.doctors_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.doctors_id_seq OWNER TO postgres;

--
-- TOC entry 5034 (class 0 OID 0)
-- Dependencies: 223
-- Name: doctors_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.doctors_id_seq OWNED BY public.doctors.id;


--
-- TOC entry 230 (class 1259 OID 82784)
-- Name: examinations; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.examinations (
    id bigint NOT NULL,
    registration_id bigint NOT NULL,
    complaint text NOT NULL,
    systolic smallint NOT NULL,
    diastolic smallint NOT NULL,
    pulse smallint NOT NULL,
    temperature numeric(4,1) NOT NULL,
    respiratory_rate smallint NOT NULL,
    weight numeric(5,2) NOT NULL,
    height numeric(5,2) NOT NULL,
    examined_at timestamp without time zone DEFAULT CURRENT_TIMESTAMP NOT NULL,
    examined_by bigint NOT NULL,
    created_at timestamp without time zone DEFAULT CURRENT_TIMESTAMP,
    updated_at timestamp without time zone DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT chk_examinations_diastolic CHECK ((diastolic > 0)),
    CONSTRAINT chk_examinations_height CHECK ((height > (0)::numeric)),
    CONSTRAINT chk_examinations_pulse CHECK ((pulse > 0)),
    CONSTRAINT chk_examinations_respiratory_rate CHECK ((respiratory_rate > 0)),
    CONSTRAINT chk_examinations_systolic CHECK ((systolic > 0)),
    CONSTRAINT chk_examinations_temperature CHECK ((temperature > (0)::numeric)),
    CONSTRAINT chk_examinations_weight CHECK ((weight > (0)::numeric))
);


ALTER TABLE public.examinations OWNER TO postgres;

--
-- TOC entry 229 (class 1259 OID 82783)
-- Name: examinations_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.examinations_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.examinations_id_seq OWNER TO postgres;

--
-- TOC entry 5035 (class 0 OID 0)
-- Dependencies: 229
-- Name: examinations_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.examinations_id_seq OWNED BY public.examinations.id;


--
-- TOC entry 232 (class 1259 OID 90684)
-- Name: medical_records; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.medical_records (
    id bigint NOT NULL,
    registration_id bigint NOT NULL,
    doctor_id bigint NOT NULL,
    diagnosis text NOT NULL,
    treatment text NOT NULL,
    notes text,
    examined_at timestamp without time zone DEFAULT CURRENT_TIMESTAMP NOT NULL,
    created_at timestamp without time zone DEFAULT CURRENT_TIMESTAMP,
    updated_at timestamp without time zone DEFAULT CURRENT_TIMESTAMP
);


ALTER TABLE public.medical_records OWNER TO postgres;

--
-- TOC entry 231 (class 1259 OID 90683)
-- Name: medical_records_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.medical_records_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.medical_records_id_seq OWNER TO postgres;

--
-- TOC entry 5036 (class 0 OID 0)
-- Dependencies: 231
-- Name: medical_records_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.medical_records_id_seq OWNED BY public.medical_records.id;


--
-- TOC entry 222 (class 1259 OID 82637)
-- Name: patients; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.patients (
    id bigint NOT NULL,
    medical_record_number character varying(20) NOT NULL,
    nik character varying(16) NOT NULL,
    name character varying(150) NOT NULL,
    gender character varying(10) NOT NULL,
    birth_date date NOT NULL,
    address text,
    phone character varying(20),
    is_active boolean DEFAULT true NOT NULL,
    created_at timestamp without time zone DEFAULT CURRENT_TIMESTAMP,
    updated_at timestamp without time zone DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT patients_birth_date_check CHECK ((birth_date <= CURRENT_DATE)),
    CONSTRAINT patients_gender_check CHECK (((gender)::text = ANY ((ARRAY['L'::character varying, 'P'::character varying])::text[])))
);


ALTER TABLE public.patients OWNER TO postgres;

--
-- TOC entry 221 (class 1259 OID 82636)
-- Name: patients_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.patients_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.patients_id_seq OWNER TO postgres;

--
-- TOC entry 5037 (class 0 OID 0)
-- Dependencies: 221
-- Name: patients_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.patients_id_seq OWNED BY public.patients.id;


--
-- TOC entry 220 (class 1259 OID 82622)
-- Name: polyclinics; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.polyclinics (
    id bigint NOT NULL,
    name character varying(100) NOT NULL,
    description text,
    location character varying(150),
    created_at timestamp without time zone DEFAULT CURRENT_TIMESTAMP,
    updated_at timestamp without time zone DEFAULT CURRENT_TIMESTAMP
);


ALTER TABLE public.polyclinics OWNER TO postgres;

--
-- TOC entry 219 (class 1259 OID 82621)
-- Name: polyclinics_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.polyclinics_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.polyclinics_id_seq OWNER TO postgres;

--
-- TOC entry 5038 (class 0 OID 0)
-- Dependencies: 219
-- Name: polyclinics_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.polyclinics_id_seq OWNED BY public.polyclinics.id;


--
-- TOC entry 228 (class 1259 OID 82743)
-- Name: registrations; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.registrations (
    id bigint NOT NULL,
    registration_number character varying(30) NOT NULL,
    visit_date date NOT NULL,
    patient_id bigint NOT NULL,
    polyclinic_id bigint NOT NULL,
    doctor_id bigint NOT NULL,
    payment_type character varying(10) NOT NULL,
    chief_complaint text NOT NULL,
    status character varying(20) DEFAULT 'MENUNGGU'::character varying NOT NULL,
    created_at timestamp without time zone DEFAULT CURRENT_TIMESTAMP,
    updated_at timestamp without time zone DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT registrations_payment_type_check CHECK (((payment_type)::text = ANY ((ARRAY['UMUM'::character varying, 'BPJS'::character varying])::text[]))),
    CONSTRAINT registrations_status_check CHECK (((status)::text = ANY ((ARRAY['MENUNGGU'::character varying, 'DIPERIKSA'::character varying, 'SELESAI'::character varying, 'BATAL'::character varying])::text[])))
);


ALTER TABLE public.registrations OWNER TO postgres;

--
-- TOC entry 227 (class 1259 OID 82742)
-- Name: registrations_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.registrations_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.registrations_id_seq OWNER TO postgres;

--
-- TOC entry 5039 (class 0 OID 0)
-- Dependencies: 227
-- Name: registrations_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.registrations_id_seq OWNED BY public.registrations.id;


--
-- TOC entry 226 (class 1259 OID 82688)
-- Name: users; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.users (
    id bigint NOT NULL,
    name character varying(100) NOT NULL,
    email character varying(150) NOT NULL,
    password character varying(255) NOT NULL,
    role character varying(20) NOT NULL,
    status boolean DEFAULT true NOT NULL,
    created_at timestamp without time zone DEFAULT CURRENT_TIMESTAMP,
    updated_at timestamp without time zone DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT users_role_check CHECK (((role)::text = ANY ((ARRAY['admin'::character varying, 'petugas'::character varying, 'dokter'::character varying])::text[])))
);


ALTER TABLE public.users OWNER TO postgres;

--
-- TOC entry 225 (class 1259 OID 82687)
-- Name: users_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.users_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.users_id_seq OWNER TO postgres;

--
-- TOC entry 5040 (class 0 OID 0)
-- Dependencies: 225
-- Name: users_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.users_id_seq OWNED BY public.users.id;


--
-- TOC entry 4792 (class 2604 OID 82665)
-- Name: doctors id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.doctors ALTER COLUMN id SET DEFAULT nextval('public.doctors_id_seq'::regclass);


--
-- TOC entry 4804 (class 2604 OID 82787)
-- Name: examinations id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.examinations ALTER COLUMN id SET DEFAULT nextval('public.examinations_id_seq'::regclass);


--
-- TOC entry 4808 (class 2604 OID 90687)
-- Name: medical_records id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.medical_records ALTER COLUMN id SET DEFAULT nextval('public.medical_records_id_seq'::regclass);


--
-- TOC entry 4788 (class 2604 OID 82640)
-- Name: patients id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.patients ALTER COLUMN id SET DEFAULT nextval('public.patients_id_seq'::regclass);


--
-- TOC entry 4785 (class 2604 OID 82625)
-- Name: polyclinics id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.polyclinics ALTER COLUMN id SET DEFAULT nextval('public.polyclinics_id_seq'::regclass);


--
-- TOC entry 4800 (class 2604 OID 82746)
-- Name: registrations id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.registrations ALTER COLUMN id SET DEFAULT nextval('public.registrations_id_seq'::regclass);


--
-- TOC entry 4796 (class 2604 OID 82691)
-- Name: users id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.users ALTER COLUMN id SET DEFAULT nextval('public.users_id_seq'::regclass);


--
-- TOC entry 5020 (class 0 OID 82662)
-- Dependencies: 224
-- Data for Name: doctors; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.doctors (id, polyclinic_id, name, sip_number, gender, phone, address, is_active, created_at, updated_at, user_id) FROM stdin;
1	2	RAHMAN	1234567888	P	0838610487066	Sekartejo,PIturuh,Purworejo, Jawa Tengah\r\nKrajan,Sekartejo\r\nKrajan,Sekartejorwwrwr	f	2026-12-07 20:50:50.871585	2026-12-07 14:05:37	4
2	2	RAHMAN HAKIM	12345678	L	083861048706	Sekartejo,PIturuh,Purworejo, Jawa Tengah\r\nKrajan,Sekartejo\r\nKrajan,Sekartejo	t	2026-12-07 21:10:58.890658	2026-12-07 21:10:58.890658	5
3	3	Median Tofani	12345678888	L	083861048706	Sekartejo,PIturuh,Purworejo, Jawa Tengah\r\nKrajan,Sekartejo\r\nKrajan,Sekartejo	t	2026-12-08 12:57:41.13552	2026-12-08 12:57:41.13552	7
\.


--
-- TOC entry 5026 (class 0 OID 82784)
-- Dependencies: 230
-- Data for Name: examinations; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.examinations (id, registration_id, complaint, systolic, diastolic, pulse, temperature, respiratory_rate, weight, height, examined_at, examined_by, created_at, updated_at) FROM stdin;
1	1	adadad	123	87	132	35.6	123	60.00	158.00	2026-12-08 14:54:26.173844	2	2026-12-08 14:54:26.173844	2026-12-08 14:54:26.173844
2	4	adadadad	123	121	888	99.0	999	100.00	100.00	2026-12-08 15:08:23.476163	2	2026-12-08 15:08:23.476163	2026-12-08 15:08:23.476163
\.


--
-- TOC entry 5028 (class 0 OID 90684)
-- Dependencies: 232
-- Data for Name: medical_records; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.medical_records (id, registration_id, doctor_id, diagnosis, treatment, notes, examined_at, created_at, updated_at) FROM stdin;
1	1	3	Pneyakit  Jantung	obat  penyakit jantung	segera  di  usg dulu	2026-12-08 22:15:34.952603	2026-12-08 22:15:34.952603	2026-12-08 22:15:34.952603
\.


--
-- TOC entry 5018 (class 0 OID 82637)
-- Dependencies: 222
-- Data for Name: patients; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.patients (id, medical_record_number, nik, name, gender, birth_date, address, phone, is_active, created_at, updated_at) FROM stdin;
4	RM-004	3306110505030008	Median Tofani	L	2026-12-08	DUSUN KRAJAN, RT 03 RW 01,DESA SAKARTEJO, KECAMATAN PITURUH, KABUPATEN  PURWOREJO	083861048706	t	2026-12-08 09:51:51.54309	2026-12-08 05:36:23
3	RM-003	3306110505030004	RAHMAN HAKIM	L	2026-12-08	Sekartejo,PIturuh,Purworejo, Jawa Tengah\r\nKrajan,Sekartejo\r\nKrajan,Sekartejo	083861048706	t	2026-12-08 09:50:54.172221	2026-12-08 08:06:22
2	RM-002	3306110505030003	Shella Iskandar	L	2026-12-08	Sekartejo,PIturuh,Purworejo, Jawa Tengah\r\nKrajan,Sekartejo\r\nKrajan,Sekartejo	083861048706	t	2026-12-08 09:50:32.010914	2026-12-08 08:06:50
1	RM-001	3306110505055555	Difa Azzahra	L	2026-12-08	Sekartejo,PIturuh,Purworejo, Jawa Tengah\r\nKrajan,Sekartejo\r\nKrajan,Sekartejo	083861048706	t	2026-12-08 09:34:17.496068	2026-12-08 08:07:17
\.


--
-- TOC entry 5016 (class 0 OID 82622)
-- Dependencies: 220
-- Data for Name: polyclinics; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.polyclinics (id, name, description, location, created_at, updated_at) FROM stdin;
2	Poli Mata	Poli Mata	Lantai 1	2026-12-07 20:50:03.466417	2026-12-07 20:50:03.466417
3	Poli Gigi	Poli Gigi	Lantai 2	2026-12-08 12:56:35.497666	2026-12-08 12:56:35.497666
4	Poli Penyakit Dalam	Poli Penyakit Dalam	Lantai 2	2026-12-09 08:16:23.879608	2026-12-09 08:16:23.879608
\.


--
-- TOC entry 5024 (class 0 OID 82743)
-- Dependencies: 228
-- Data for Name: registrations; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.registrations (id, registration_number, visit_date, patient_id, polyclinic_id, doctor_id, payment_type, chief_complaint, status, created_at, updated_at) FROM stdin;
3	REG-20261208-3950DB9B	2026-12-08	3	3	3	UMUM	adasadads	BATAL	2026-12-08 14:08:52.727813	2026-12-08 14:08:52.727813
4	REG-20261208-4703F213	2026-12-08	1	3	3	UMUM	adada	DIPERIKSA	2026-12-08 15:07:37.027815	2026-12-08 15:07:37.027815
1	REG-20261208-10679557	2026-12-08	4	3	3	UMUM	sakit  gigi	SELESAI	2026-12-08 13:23:07.856343	2026-12-08 15:15:34
\.


--
-- TOC entry 5022 (class 0 OID 82688)
-- Dependencies: 226
-- Data for Name: users; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.users (id, name, email, password, role, status, created_at, updated_at) FROM stdin;
1	Administrator	admin@simrs.local	$2y$10$.PkAu43WLwunmSjAOyyA7Ow6mi6YptYDt/xt8yrk4WoPoOkkLsSCq	admin	t	2026-12-07 15:19:53.746657	2026-12-07 15:19:53.746657
2	Petugas Pendaftaran	petugas@simrs.local	$2y$10$a0dFla79sd5CnYzB3PCoHuGV2fmq/80Dgd2cG8NjEkihyFbADxbm6	petugas	t	2026-12-07 15:19:53.875604	2026-12-07 15:19:53.875604
3	Dokter	dokter@simrs.local	$2y$10$3ax1HgnQ1pUOn26RO1ug4OBu0V0wJjFu0jCqp94tONWYJ/OhkUdB6	dokter	t	2026-12-07 15:19:53.989923	2026-12-07 15:19:53.989923
4	RAHMAN HAKIM	hakimrahman111@gmail.com	$2y$10$A/Dt7Ak31VzjcmrTg8hWNeO.NUrorde67932rmLlezNIv7c9u1mDm	dokter	t	2026-12-07 20:50:50.871585	2026-12-07 20:50:50.871585
5	RAHMAN HAKIM	hakimrahman777@gmail.com	$2y$10$cBrMTlXGckXFdP5yBWMKFuBJAjVFvzUsNB.SiFOv2bOBJi0dg.jPi	dokter	t	2026-12-07 21:10:58.890658	2026-12-07 21:10:58.890658
6	RAHMAN HAKIMM	petugass@gmail.com	$2y$10$0gmjKpZ3lFVYJcBoUMfTeOwpq.hTt8cSrvPxSk5oQQB8y6huREZk.	petugas	f	2026-12-07 22:35:35.518521	2026-12-07 22:35:35.518521
7	Median Tofani	hakimrahman261@gmail.com	$2y$10$nXW2a1uozplnC8nqGSODw./o8tlm5bRfOtZdu8ZPqHbt6s8vsezVa	dokter	t	2026-12-08 12:57:41.13552	2026-12-08 12:57:41.13552
\.


--
-- TOC entry 5041 (class 0 OID 0)
-- Dependencies: 223
-- Name: doctors_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.doctors_id_seq', 3, true);


--
-- TOC entry 5042 (class 0 OID 0)
-- Dependencies: 229
-- Name: examinations_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.examinations_id_seq', 2, true);


--
-- TOC entry 5043 (class 0 OID 0)
-- Dependencies: 231
-- Name: medical_records_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.medical_records_id_seq', 1, true);


--
-- TOC entry 5044 (class 0 OID 0)
-- Dependencies: 221
-- Name: patients_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.patients_id_seq', 4, true);


--
-- TOC entry 5045 (class 0 OID 0)
-- Dependencies: 219
-- Name: polyclinics_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.polyclinics_id_seq', 4, true);


--
-- TOC entry 5046 (class 0 OID 0)
-- Dependencies: 227
-- Name: registrations_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.registrations_id_seq', 4, true);


--
-- TOC entry 5047 (class 0 OID 0)
-- Dependencies: 225
-- Name: users_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.users_id_seq', 7, true);


--
-- TOC entry 4836 (class 2606 OID 82679)
-- Name: doctors doctors_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.doctors
    ADD CONSTRAINT doctors_pkey PRIMARY KEY (id);


--
-- TOC entry 4838 (class 2606 OID 82681)
-- Name: doctors doctors_sip_number_key; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.doctors
    ADD CONSTRAINT doctors_sip_number_key UNIQUE (sip_number);


--
-- TOC entry 4840 (class 2606 OID 82827)
-- Name: doctors doctors_user_id_key; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.doctors
    ADD CONSTRAINT doctors_user_id_key UNIQUE (user_id);


--
-- TOC entry 4852 (class 2606 OID 82813)
-- Name: examinations examinations_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.examinations
    ADD CONSTRAINT examinations_pkey PRIMARY KEY (id);


--
-- TOC entry 4854 (class 2606 OID 82815)
-- Name: examinations examinations_registration_id_key; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.examinations
    ADD CONSTRAINT examinations_registration_id_key UNIQUE (registration_id);


--
-- TOC entry 4856 (class 2606 OID 90700)
-- Name: medical_records medical_records_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.medical_records
    ADD CONSTRAINT medical_records_pkey PRIMARY KEY (id);


--
-- TOC entry 4858 (class 2606 OID 90702)
-- Name: medical_records medical_records_registration_id_key; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.medical_records
    ADD CONSTRAINT medical_records_registration_id_key UNIQUE (registration_id);


--
-- TOC entry 4830 (class 2606 OID 82658)
-- Name: patients patients_medical_record_number_key; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.patients
    ADD CONSTRAINT patients_medical_record_number_key UNIQUE (medical_record_number);


--
-- TOC entry 4832 (class 2606 OID 82660)
-- Name: patients patients_nik_key; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.patients
    ADD CONSTRAINT patients_nik_key UNIQUE (nik);


--
-- TOC entry 4834 (class 2606 OID 82656)
-- Name: patients patients_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.patients
    ADD CONSTRAINT patients_pkey PRIMARY KEY (id);


--
-- TOC entry 4826 (class 2606 OID 82635)
-- Name: polyclinics polyclinics_name_key; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.polyclinics
    ADD CONSTRAINT polyclinics_name_key UNIQUE (name);


--
-- TOC entry 4828 (class 2606 OID 82633)
-- Name: polyclinics polyclinics_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.polyclinics
    ADD CONSTRAINT polyclinics_pkey PRIMARY KEY (id);


--
-- TOC entry 4847 (class 2606 OID 82764)
-- Name: registrations registrations_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.registrations
    ADD CONSTRAINT registrations_pkey PRIMARY KEY (id);


--
-- TOC entry 4849 (class 2606 OID 82766)
-- Name: registrations registrations_registration_number_key; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.registrations
    ADD CONSTRAINT registrations_registration_number_key UNIQUE (registration_number);


--
-- TOC entry 4843 (class 2606 OID 82707)
-- Name: users users_email_key; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.users
    ADD CONSTRAINT users_email_key UNIQUE (email);


--
-- TOC entry 4845 (class 2606 OID 82705)
-- Name: users users_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.users
    ADD CONSTRAINT users_pkey PRIMARY KEY (id);


--
-- TOC entry 4850 (class 1259 OID 82782)
-- Name: uq_active_patient_registration; Type: INDEX; Schema: public; Owner: postgres
--

CREATE UNIQUE INDEX uq_active_patient_registration ON public.registrations USING btree (patient_id, doctor_id, visit_date) WHERE ((status)::text = ANY ((ARRAY['MENUNGGU'::character varying, 'DIPERIKSA'::character varying])::text[]));


--
-- TOC entry 4841 (class 1259 OID 82741)
-- Name: uq_doctors_id_polyclinic; Type: INDEX; Schema: public; Owner: postgres
--

CREATE UNIQUE INDEX uq_doctors_id_polyclinic ON public.doctors USING btree (id, polyclinic_id);


--
-- TOC entry 4859 (class 2606 OID 82682)
-- Name: doctors fk_doctors_polyclinics; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.doctors
    ADD CONSTRAINT fk_doctors_polyclinics FOREIGN KEY (polyclinic_id) REFERENCES public.polyclinics(id) ON UPDATE CASCADE ON DELETE RESTRICT;


--
-- TOC entry 4860 (class 2606 OID 82828)
-- Name: doctors fk_doctors_users; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.doctors
    ADD CONSTRAINT fk_doctors_users FOREIGN KEY (user_id) REFERENCES public.users(id) ON UPDATE CASCADE ON DELETE RESTRICT;


--
-- TOC entry 4864 (class 2606 OID 82816)
-- Name: examinations fk_examinations_registration; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.examinations
    ADD CONSTRAINT fk_examinations_registration FOREIGN KEY (registration_id) REFERENCES public.registrations(id) ON UPDATE CASCADE ON DELETE RESTRICT;


--
-- TOC entry 4865 (class 2606 OID 82821)
-- Name: examinations fk_examinations_user; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.examinations
    ADD CONSTRAINT fk_examinations_user FOREIGN KEY (examined_by) REFERENCES public.users(id) ON UPDATE CASCADE ON DELETE RESTRICT;


--
-- TOC entry 4866 (class 2606 OID 90708)
-- Name: medical_records fk_medical_records_doctor; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.medical_records
    ADD CONSTRAINT fk_medical_records_doctor FOREIGN KEY (doctor_id) REFERENCES public.doctors(id) ON UPDATE CASCADE ON DELETE RESTRICT;


--
-- TOC entry 4867 (class 2606 OID 90703)
-- Name: medical_records fk_medical_records_registration; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.medical_records
    ADD CONSTRAINT fk_medical_records_registration FOREIGN KEY (registration_id) REFERENCES public.registrations(id) ON UPDATE CASCADE ON DELETE RESTRICT;


--
-- TOC entry 4861 (class 2606 OID 82777)
-- Name: registrations fk_registrations_doctor_polyclinic; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.registrations
    ADD CONSTRAINT fk_registrations_doctor_polyclinic FOREIGN KEY (doctor_id, polyclinic_id) REFERENCES public.doctors(id, polyclinic_id) ON UPDATE CASCADE ON DELETE RESTRICT;


--
-- TOC entry 4862 (class 2606 OID 82767)
-- Name: registrations fk_registrations_patient; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.registrations
    ADD CONSTRAINT fk_registrations_patient FOREIGN KEY (patient_id) REFERENCES public.patients(id) ON UPDATE CASCADE ON DELETE RESTRICT;


--
-- TOC entry 4863 (class 2606 OID 82772)
-- Name: registrations fk_registrations_polyclinic; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.registrations
    ADD CONSTRAINT fk_registrations_polyclinic FOREIGN KEY (polyclinic_id) REFERENCES public.polyclinics(id) ON UPDATE CASCADE ON DELETE RESTRICT;


-- Completed on 2026-12-09 08:47:42

--
-- PostgreSQL database dump complete
--

\unrestrict 8fQSpSf0gzk0j9We7RQijV7e0aBi0hyjbbrMNS2mNyqaMisWWtzE5pbPUhY5r14

