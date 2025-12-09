import { TestBed } from '@angular/core/testing';

import { EditEtatProspectService } from './edit-etat-prospect.service';

describe('EditEtatProspectService', () => {
  let service: EditEtatProspectService;

  beforeEach(() => {
    TestBed.configureTestingModule({});
    service = TestBed.inject(EditEtatProspectService);
  });

  it('should be created', () => {
    expect(service).toBeTruthy();
  });
});
