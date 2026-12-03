export interface ResumeProfile {
    name: string;
    headline: string;
    phone: string;
    email: string;
    linkedin: string;
    website: string;
    address: string;
    summary: string;
}

export interface ResumeExperience {
    company: string;
    location: string;
    start: string;
    end: string;
    position: string;
    description: string;
    bullets: string;
}

export interface ResumeEducation {
    institution: string;
    location: string;
    start: string;
    end: string;
    degree: string;
    score: string;
    activities: string;
}

export interface ResumeOrganization {
    name: string;
    location: string;
    start: string;
    end: string;
    position: string;
    description: string;
    bullets: string;
}

export interface ResumeListItem {
    category: string;
    year: string;
    details: string;
}

export interface ResumeData {
    profile: ResumeProfile;
    experiences: ResumeExperience[];
    education: ResumeEducation[];
    organizations: ResumeOrganization[];
    skills: ResumeListItem[];
    additional: ResumeListItem[];
}

export interface ResumeFormData {
    resume: ResumeData;
    photo: File | null;
    remove_photo: boolean;
}
