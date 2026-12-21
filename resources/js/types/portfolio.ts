export type Project = {
    id: number;
    title: string;
    description: string;
    category: string;
    project_url: string | null;
    created_at: string;
    updated_at: string;
};

export type ContactMessage = {
    id: number;
    name: string;
    email: string;
    message: string;
    read_at: string | null;
    created_at: string;
    updated_at: string;
};

export type DashboardStats = {
    projectsCount: number;
    unreadMessagesCount: number;
    totalMessagesCount: number;
};
