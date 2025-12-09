import { ComponentFixture, TestBed } from '@angular/core/testing';

import { NouveauxClientsComponent } from './nouveaux-clients.component';

describe('NouveauxClientsComponent', () => {
  let component: NouveauxClientsComponent;
  let fixture: ComponentFixture<NouveauxClientsComponent>;

  beforeEach(async () => {
    await TestBed.configureTestingModule({
      imports: [NouveauxClientsComponent]
    })
    .compileComponents();

    fixture = TestBed.createComponent(NouveauxClientsComponent);
    component = fixture.componentInstance;
    fixture.detectChanges();
  });

  it('should create', () => {
    expect(component).toBeTruthy();
  });
});
