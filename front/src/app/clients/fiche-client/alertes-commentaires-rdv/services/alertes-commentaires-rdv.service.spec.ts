import {TestBed} from '@angular/core/testing';

import {AlertesCommentairesService} from './alertes-commentaires-rdv.service';

describe('AlertesCommentairesService', () => {
    let service: AlertesCommentairesService;

    beforeEach(() => {
        TestBed.configureTestingModule({});
        service = TestBed.inject(AlertesCommentairesService);
    });

    it('should be created', () => {
        expect(service).toBeTruthy();
    });
});
